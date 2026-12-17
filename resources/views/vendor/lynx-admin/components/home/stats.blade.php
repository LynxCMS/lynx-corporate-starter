{{--
    Lynx admin's row of stats (components/home/stats), redrawn as one ruled strip: each number with
    its icon, what it counts below, and a line between stats. Every cell draws a line above and
    before itself and moves one pixel over, and the strip cuts off the outer ones, so the lines hold
    however the cells wrap. The margins are inline styles because the admin's CSS is built in
    advance, without a class for them.
--}}
@props(['stats'])
@if ($stats !== [])
    <section aria-label="{{ __('lynx-admin::home.stats.label') }}" {{ $attributes }}>
        <div class="overflow-hidden border-y">
            <ul class="grid grid-cols-2 md:grid-cols-[repeat(auto-fit,minmax(11rem,1fr))]" style="margin-block-start: -1px; margin-inline-start: -1px">
                @foreach ($stats as $stat)
                    @php($tag = $stat['url'] === null ? 'div' : 'a')
                    <li class="min-w-0 border-s border-t" data-home-stat="{{ $stat['key'] }}">
                        <{{ $tag }} @if ($stat['url'] !== null) href="{{ $stat['url'] }}" @endif
                            @class(['text-muted-foreground grid h-full min-w-0 content-start gap-1 p-4 outline-none', 'hover:bg-muted/60 focus-visible:ring-ring/50 focus-visible:ring-[3px] focus-visible:ring-inset' => $stat['url'] !== null])>
                            <span class="flex min-w-0 items-center gap-2">
                                @if ($stat['icon'] !== null)
                                    <x-lynx-admin::ui.icon :name="$stat['icon']" class="text-primary dark:text-[color-mix(in_oklab,var(--primary),var(--foreground)_30%)] size-4 shrink-0" aria-hidden="true" />
                                @endif
                                <span class="text-2xl font-semibold tabular-nums">{{ is_int($stat['value']) ? \LynxCms\Core\Support\LocalizedNumber::format($stat['value']) : $stat['value'] }}</span>
                            </span>
                            <span class="text-sm">{{ $stat['label'] }}</span>
                        </{{ $tag }}>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
