<?php

declare(strict_types=1);

namespace App\Stats\Admin;

use App\Stats\PageStats;
use Illuminate\Support\Number;

/**
 * The admin home's stat of views over the last seven full days, with the change from the seven
 * before. Today is left out: a day still running would make every week look like a fall.
 */
final readonly class WeeklyViews
{
    private const int DAYS = 7;

    public function __construct(private PageStats $stats) {}

    /** The views and the change, such as "1,250 (+12%)"; only the views when the week before had none. */
    public function text(): string
    {
        $today = $this->stats->sum(PageStats::VIEW, 1);
        $week = $this->stats->sum(PageStats::VIEW, self::DAYS + 1);
        $before = $this->stats->sum(PageStats::VIEW, self::DAYS * 2 + 1) - $week;
        $views = $week - $today;
        $text = (string) Number::format($views, locale: app()->getLocale());

        return $before === 0 ? $text : "{$text} ({$this->change($views, $before)})";
    }

    private function change(int $views, int $before): string
    {
        $percent = (int) round(($views - $before) / $before * 100);

        return ($percent > 0 ? '+' : '').Number::percentage($percent, locale: app()->getLocale());
    }
}
