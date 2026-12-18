<?php

declare(strict_types=1);

namespace App\Stats\Admin;

use App\Stats\PageStats;
use Illuminate\Support\Number;

/**
 * The admin home's stat of views over the last seven full days, with the change from the seven
 * before as the stat's detail line. Today is left out: a day still running would make every week
 * look like a fall.
 */
final readonly class WeeklyViews
{
    private const int DAYS = 7;

    public function __construct(private PageStats $stats) {}

    /** The views of the last seven full days. */
    public function views(): int
    {
        return $this->week() - $this->stats->sum(PageStats::VIEW, 1);
    }

    /** The change from the seven days before, such as "+12%"; null when those had no views. */
    public function change(): ?string
    {
        $before = $this->stats->sum(PageStats::VIEW, self::DAYS * 2 + 1) - $this->week();

        if ($before === 0) {
            return null;
        }

        $percent = (int) round(($this->views() - $before) / $before * 100);

        return ($percent > 0 ? '+' : '').Number::percentage($percent, locale: app()->getLocale());
    }

    /** The views since seven full days ago, today included. */
    private function week(): int
    {
        return $this->stats->sum(PageStats::VIEW, self::DAYS + 1);
    }
}
