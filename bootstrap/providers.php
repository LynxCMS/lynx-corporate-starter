<?php

use App\Dashboard\DashboardServiceProvider;
use App\Providers\AppServiceProvider;
use App\Stats\StatsServiceProvider;

return [
    AppServiceProvider::class,
    StatsServiceProvider::class,
    DashboardServiceProvider::class,
];
