{{-- The admin home's most visited pages and most downloaded files of the last 30 days, in two tabs (App\Stats\Admin\TopLists). --}}
@php
    $top = app(\App\Stats\Admin\TopLists::class);
    $lists = [
        'pages' => ['rows' => $top->pages(), 'icon' => 'eye', 'empty' => __('stats.no_views')],
        'files' => ['rows' => $top->files(), 'icon' => 'download', 'empty' => __('stats.no_downloads')],
    ];
    $format = fn (int $number): string => \Illuminate\Support\Number::format($number, locale: app()->getLocale());
    // Each row is its own grid, so the count column takes the width of the longest count in the list.
    $countWidth = fn (array $rows): int => max(array_map(fn (array $row): int => mb_strlen($format($row['total'])), $rows));
@endphp
<section aria-labelledby="home-stats-popular" data-home-panel="stats-popular">
    <x-lynx-admin::ui.tabs value="pages" class="gap-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 id="home-stats-popular" class="flex items-center gap-2 text-base font-semibold">
                <x-lynx-admin::ui.icon name="trending-up" class="text-primary dark:text-[color-mix(in_oklab,var(--primary),var(--foreground)_30%)] size-4 shrink-0" aria-hidden="true" />
                {{ __('stats.popular') }}
            </h2>
            <x-lynx-admin::ui.tabs-list aria-labelledby="home-stats-popular">
                @foreach (array_keys($lists) as $key)
                    <x-lynx-admin::ui.tabs-trigger :value="$key">{{ __('stats.'.$key) }}</x-lynx-admin::ui.tabs-trigger>
                @endforeach
            </x-lynx-admin::ui.tabs-list>
        </div>
        @foreach ($lists as $key => $list)
            <x-lynx-admin::ui.tabs-content :value="$key" data-stats-list="{{ $key }}">
                @if ($list['rows'] === [])
                    <x-lynx-admin::empty-state compact :icon="$list['icon']" :title="$list['empty']" :help="__('stats.empty_help')" />
                @else
                    <ul class="border-t">
                        @foreach ($list['rows'] as $row)
                            @include('stats.home.row', ['countWidth' => $countWidth($list['rows'])])
                        @endforeach
                    </ul>
                @endif
            </x-lynx-admin::ui.tabs-content>
        @endforeach
    </x-lynx-admin::ui.tabs>
</section>
