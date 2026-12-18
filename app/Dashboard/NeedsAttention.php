<?php

declare(strict_types=1);

namespace App\Dashboard;

use LynxCms\Admin\AdminAccess;
use LynxCms\Admin\Home\HomeOverview;
use LynxCms\Forms\Admin\FormsHomePanel;
use LynxCms\Insights\Admin\ReportView;

/**
 * What waits for someone, most urgent first: schedules that failed or are late, new form
 * submissions, open insights and drafts. Each kind shows a few and links to the rest; a kind with
 * nothing, or that the current user may not see, is left out.
 *
 * @phpstan-type Item array{title: string, url: string, detail: string, badge: string|null, aside: string|null}
 * @phpstan-type Group array{kind: string, items: list<Item>, total: int, url: string}
 */
final readonly class NeedsAttention
{
    private const int SHOWN = 3;

    public function __construct(private AdminAccess $access, private Schedules $schedules, private HomeOverview $overview, private ReportView $insights) {}

    /** @return list<Group> */
    public function groups(): array
    {
        $groups = [];

        foreach ([$this->late(), $this->submissions(), $this->insights(), $this->drafts()] as $group) {
            if ($group !== null && $group['total'] > 0) {
                $groups[] = $group;
            }
        }

        return $groups;
    }

    /** @return Group */
    private function late(): array
    {
        $late = $this->schedules->late();

        return $this->group('overdue', count($late), route('lynx.admin.pages', ['filter' => 'scheduled']), array_map(fn (array $entry): array => [
            'title' => $entry['title'],
            'url' => $entry['url'],
            'detail' => $entry['what'],
            'badge' => $entry['failed'] ? (string) __('lynx-admin::home.upcoming.failed') : null,
            'aside' => $entry['when'],
        ], $late));
    }

    /** @return Group|null */
    private function submissions(): ?array
    {
        if (! $this->access->allows('forms.view')) {
            return null;
        }

        $new = FormsHomePanel::data();

        return $this->group('submission', $new['total'], route('lynx.admin.forms'), array_map(fn (array $submission): array => [
            'title' => $submission['summary'],
            'url' => $submission['url'],
            'detail' => __('dashboard.submission').' · '.$submission['form'],
            'badge' => null,
            'aside' => $submission['date'],
        ], $new['submissions']));
    }

    /**
     * One row for all of them: an insight is read on its own screen.
     *
     * @return Group|null
     */
    private function insights(): ?array
    {
        $open = $this->access->allows('insights.view') ? $this->insights->openCount() : 0;

        return $open === 0 ? null : $this->group('insights', 1, route('lynx.admin.insights'), [[
            'title' => trans_choice('dashboard.insights', $open),
            'url' => route('lynx.admin.insights'),
            'detail' => (string) __('dashboard.insights_detail'),
            'badge' => null,
            'aside' => null,
        ]]);
    }

    /** @return Group */
    private function drafts(): array
    {
        $drafts = $this->overview->drafts();

        return $this->group('draft', $drafts['total'], route('lynx.admin.pages', ['filter' => 'drafts']), array_map(fn (array $page): array => [
            'title' => $page['title'],
            'url' => $page['url'],
            'detail' => (string) __('dashboard.draft'),
            'badge' => null,
            'aside' => $page['date'],
        ], $drafts['pages']));
    }

    /**
     * @param  list<Item>  $items
     * @return Group
     */
    private function group(string $kind, int $total, string $url, array $items): array
    {
        return ['kind' => $kind, 'items' => array_slice($items, 0, self::SHOWN), 'total' => $total, 'url' => $url];
    }
}
