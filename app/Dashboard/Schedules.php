<?php

declare(strict_types=1);

namespace App\Dashboard;

use Illuminate\Support\Carbon;
use LynxCms\Admin\Home\HomeOverview;

/**
 * Scheduled changes, split into those that went wrong (failed, or past their time) and those still
 * to come. Reads Lynx's own list, so it holds only pages the current user may see.
 */
final readonly class Schedules
{
    /** The scheduler runs every minute; a change is late once it has missed a few runs. */
    private const int GRACE_MINUTES = 5;

    public function __construct(private HomeOverview $overview) {}

    /** @return list<array{id: int, title: string, url: string, what: string, at: string, date: string, when: string, failed: bool}> */
    public function late(): array
    {
        return array_values(array_filter($this->all(), $this->isLate(...)));
    }

    /** @return list<array{id: int, title: string, url: string, what: string, at: string, date: string, when: string, failed: bool}> */
    public function upcoming(): array
    {
        return array_values(array_filter($this->all(), fn (array $entry): bool => ! $this->isLate($entry)));
    }

    /** @param  array{at: string, failed: bool}  $entry */
    private function isLate(array $entry): bool
    {
        return $entry['failed'] || Carbon::parse($entry['at'])->addMinutes(self::GRACE_MINUTES)->isPast();
    }

    /** @return list<array{id: int, title: string, url: string, what: string, at: string, date: string, when: string, failed: bool}> */
    private function all(): array
    {
        return once(fn (): array => array_map(fn (array $entry): array => [
            'id' => $entry['id'],
            'title' => $entry['title'],
            'url' => $entry['url'],
            'what' => $this->what($entry['action'], $entry['languages'], $this->isLate(['at' => $entry['iso'], 'failed' => $entry['failed']])),
            'at' => $entry['iso'],
            'date' => $entry['date'],
            'when' => $entry['when'],
            'failed' => $entry['failed'],
        ], $this->overview->upcoming()['entries']));
    }

    /**
     * What the schedule does, or should have done by now when it is late.
     *
     * @param  list<string>  $languages
     */
    private function what(string $action, array $languages, bool $isLate): string
    {
        $what = (string) __(($isLate ? 'dashboard.late.' : 'lynx-admin::home.upcoming.').$action);

        return $languages === [] ? $what : $what.' '.__('lynx-admin::home.upcoming.in', ['language' => implode(', ', $languages)]);
    }
}
