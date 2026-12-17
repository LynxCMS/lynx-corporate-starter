{{-- The admin home's most visited pages and most downloaded files of the last 30 days, in two tabs (App\Stats\Admin\TopLists). --}}
@php
    $top = app(\App\Stats\Admin\TopLists::class);
    $lists = [
        'pages' => ['rows' => $top->pages(), 'icon' => 'eye', 'empty' => __('stats.no_views')],
        'files' => ['rows' => $top->files(), 'icon' => 'download', 'empty' => __('stats.no_downloads')],
    ];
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
                            @include('stats.home.row')
                        @endforeach
                    </ul>
                @endif
            </x-lynx-admin::ui.tabs-content>
        @endforeach
    </x-lynx-admin::ui.tabs>
</section>
