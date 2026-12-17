<?php

declare(strict_types=1);

namespace App\Dashboard;

use Illuminate\Support\ServiceProvider;
use LynxCms\Admin\Home\HomeScreen;

/**
 * Arranges the admin home: one list of what needs attention in place of Lynx's panels of drafts,
 * schedules and submissions, and only the stats that change. A trial of a layout that may move
 * into Lynx, so it reads a few of Lynx's internal classes (HomeOverview, FormsHomePanel, ReportView).
 */
final class DashboardServiceProvider extends ServiceProvider
{
    /** Lynx's entries this screen leaves out: the panels it replaces, and the stats that repeat the sidebar or never change. */
    private const array REPLACED = ['drafts', 'upcoming', 'forms', 'languages', 'insights'];

    public function register(): void
    {
        $this->app->scoped(Schedules::class);
    }

    public function boot(): void
    {
        $home = app(HomeScreen::class);

        foreach (self::REPLACED as $key) {
            $home->remove($key);
        }

        $home->panel('dashboard.attention', order: 10, key: 'attention');
        $home->panel('dashboard.scheduled', visible: fn (): bool => app(Schedules::class)->upcoming() !== [], order: 20, key: 'scheduled');
    }
}
