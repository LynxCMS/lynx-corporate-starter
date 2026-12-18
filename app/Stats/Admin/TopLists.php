<?php

declare(strict_types=1);

namespace App\Stats\Admin;

use App\Stats\PageStats;
use Illuminate\Support\Facades\Cache;
use LynxCms\Core\Pages\Page;

/**
 * The admin home's lists: the most visited pages and the most downloaded files of the last 30 days,
 * each with its count and its share of the first. A file is one row, with its languages' counts.
 * Pages since deleted are left out. Kept for five minutes, so the home screen stays quick.
 *
 * @phpstan-type Row array{id: int, title: string, url: string, subjects: array<string, int>, total: int, share: float}
 */
final readonly class TopLists
{
    public const int DAYS = 30;

    private const int SHOWN = 5;

    /** Rows read for each one shown, as some may be of pages since deleted. */
    private const int CANDIDATES = 3;

    private const int CACHE_SECONDS = 300;

    public function __construct(private PageStats $stats) {}

    /** @return list<Row> */
    public function pages(): array
    {
        return Cache::remember('stats:popular:pages', self::CACHE_SECONDS, fn (): array => $this->rows(PageStats::VIEW));
    }

    /** @return list<Row> */
    public function files(): array
    {
        return Cache::remember('stats:popular:files', self::CACHE_SECONDS, fn (): array => $this->rows(PageStats::DOWNLOAD));
    }

    /** @return list<Row> */
    private function rows(string $event): array
    {
        $top = $this->stats->top($event, self::DAYS, self::SHOWN * self::CANDIDATES);
        $subjects = $this->stats->subjects(array_column($top, 'page_id'), $event, self::DAYS);
        $rows = [];

        foreach ($top as $entry) {
            $page = lynx()->pages->get($entry['page_id']);

            if ($page instanceof Page) {
                $rows[] = [
                    'id' => $entry['page_id'],
                    'title' => (string) $page->title,
                    'url' => route('lynx.admin.pages.edit', $entry['page_id']),
                    'subjects' => $subjects[$entry['page_id']] ?? [],
                    'total' => $entry['total'],
                    'share' => round($entry['total'] / max(1, $rows[0]['total'] ?? $entry['total']) * 100, 1),
                ];
            }

            if (count($rows) === self::SHOWN) {
                break;
            }
        }

        return $rows;
    }
}
