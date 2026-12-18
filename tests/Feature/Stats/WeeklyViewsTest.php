<?php

declare(strict_types=1);

use App\Models\User;
use App\Stats\Admin\WeeklyViews;
use App\Stats\PageStats;

/*
 * The admin home's stat of views over the last seven full days, with the change from the seven
 * before on its own line under the number.
 */

function recordViews(int $count, int $daysAgo): void
{
    app(PageStats::class)->record((int) home()->id, PageStats::VIEW, $count, day: now()->subDays($daysAgo));
}

it('counts the views of the last seven full days, leaving today out', function (): void {
    recordViews(100, 0);
    recordViews(30, 1);
    recordViews(20, 7);
    recordViews(500, 8);

    expect(app(WeeklyViews::class)->views())->toBe(50);
});

it('gives the change from the seven days before', function (): void {
    recordViews(150, 3);
    recordViews(100, 10);

    expect(app(WeeklyViews::class)->change())->toStartWith('+50');
});

it('gives no change when the week before had no views', function (): void {
    recordViews(150, 3);

    expect(app(WeeklyViews::class)->change())->toBeNull();
});

it('shows the change on its own line under the number', function (): void {
    recordViews(150, 3);
    recordViews(100, 10);

    $this->actingAs(User::query()->where('email', 'owner@arcturus.example')->firstOrFail())->followingRedirects()->get('/lynx')->assertOk()
        ->assertSee('data-home-stat-detail="stats-views-week"', false);
});
