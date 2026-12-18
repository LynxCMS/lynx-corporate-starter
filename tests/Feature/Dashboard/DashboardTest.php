<?php

declare(strict_types=1);

use App\Dashboard\NeedsAttention;
use App\Models\User;
use App\Stats\PageStats;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use LynxCms\Core\Actions\Pages\SaveDraft;
use LynxCms\Core\Pages\Page;
use LynxCms\Core\Support\Tables;
use LynxCms\Forms\Models\Submission;
use LynxCms\Insights\InsightState;
use LynxCms\Insights\Models\StoredInsight;

/*
 * The admin home: one list of what waits for someone (late or failed schedules, new submissions,
 * open insights, drafts), then what is scheduled next, and only the stats that change.
 */

beforeEach(function (): void {
    Submission::query()->delete();
    DB::table(Tables::SCHEDULES)->delete();
    StoredInsight::query()->update(['state' => InsightState::Dismissed->value]);
});

function dashboard(): TestResponse
{
    $owner = User::query()->where('email', 'owner@arcturus.example')->firstOrFail();

    return test()->actingAs($owner)->followingRedirects()->get('/lynx')->assertOk();
}

function resources(): Page
{
    return lynx()->pages->get('/resources/') ?? throw new RuntimeException('The Resources page is missing.');
}

function newSubmissions(int $count): void
{
    foreach (range(1, $count) as $number) {
        Submission::query()->create(['uuid' => (string) Str::uuid(), 'form' => 'download', 'data' => ['name' => "Person {$number}"], 'fields' => [], 'status' => 'new']);
    }
}

it('says so in one line when nothing waits', function (): void {
    $response = dashboard();

    expect(dataValues($response, 'data-attention'))->toBe([])
        ->and(dataValues($response, 'data-home-panel'))->toBe(['attention', 'stats-popular', 'recent']);
    $response->assertSee('data-attention-clear', false);
});

it('lists late schedules first, then submissions, insights and drafts', function (): void {
    lynx()->pages->schedule(resources(), 'en', unpublishAt: now()->addHour());
    $this->travel(2)->hours();
    newSubmissions(1);
    StoredInsight::query()->firstOrFail()->update(['state' => InsightState::Open->value]);
    lynx()->run(SaveDraft::class, ['page' => (string) resources()->id, 'values' => ['title' => 'Changed']]);

    $response = dashboard();

    expect(dataValues($response, 'data-attention'))->toBe(['overdue', 'submission', 'insights', 'draft'])
        ->and(dataValues($response, 'data-home-panel'))->not->toContain('upcoming', 'drafts', 'forms');
});

it('says what a late schedule should have done, with a badge only when it failed', function (?string $error, ?string $badge): void {
    lynx()->pages->schedule(resources(), 'en', unpublishAt: now()->addHour());
    DB::table(Tables::SCHEDULES)->update(['error' => $error]);
    $this->travel(2)->hours();
    dashboard();

    $late = app(NeedsAttention::class)->groups()[0]['items'][0];

    expect($late['detail'])->toStartWith((string) __('dashboard.late.unpublish'))
        ->and($late['badge'])->toBe($badge === null ? null : __($badge));
})->with([
    'not run' => [null, null],
    'failed' => ['It broke.', 'lynx-admin::home.upcoming.failed'],
]);

it('lists a schedule still to come as coming up, and not as waiting', function (): void {
    lynx()->pages->schedule(resources(), 'en', unpublishAt: now()->addDay());

    $response = dashboard();

    expect(dataValues($response, 'data-attention'))->toBe([])
        ->and(dataValues($response, 'data-upcoming'))->toBe([(string) resources()->id]);
});

it('gives a schedule the scheduler is about to run a few minutes before calling it late', function (): void {
    lynx()->pages->schedule(resources(), 'en', unpublishAt: now()->addHour());
    $this->travel(61)->minutes();

    expect(dataValues(dashboard(), 'data-attention'))->toBe([]);
});

it('shows a few of each kind and links to the rest', function (): void {
    newSubmissions(5);

    $response = dashboard();

    expect(dataValues($response, 'data-attention'))->toBe(['submission', 'submission', 'submission'])
        ->and(dataValues($response, 'data-attention-more'))->toBe(['submission'])
        ->and(dataValues($response, 'data-attention-total'))->toBe(['5']);
});

it('keeps the stats that change', function (): void {
    expect(dataValues(dashboard(), 'data-home-stat'))->toBe(['pages', 'unpublished', 'form-submissions', 'stats-views-week']);
});

it('compares the last seven full days of views with the seven before', function (int $before, string $shown): void {
    $stats = app(PageStats::class);
    $stats->record((int) home()->id, PageStats::VIEW, 999);
    $stats->record((int) home()->id, PageStats::VIEW, 150, day: now()->subDay());
    $before > 0 && $stats->record((int) home()->id, PageStats::VIEW, $before, day: now()->subDays(8));

    dashboard()->assertSeeText($shown);
})->with([
    'a rise' => [100, '150 (+50%)'],
    'a fall' => [300, '150 (-50%)'],
    'nothing to compare with' => [0, '150'],
]);
