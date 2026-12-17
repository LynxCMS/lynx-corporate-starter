{{-- The admin home's list of what waits for someone (App\Dashboard\NeedsAttention), or one line when nothing does. --}}
@php($groups = app(\App\Dashboard\NeedsAttention::class)->groups())
@if ($groups === [])
    <p class="text-muted-foreground flex items-center gap-2 text-sm" data-home-panel="attention" data-attention-clear>
        <x-lynx-admin::ui.icon name="circle-check" class="size-4 shrink-0" aria-hidden="true" />
        {{ __('dashboard.clear') }}
    </p>
@else
    <x-lynx-admin::home.section id="home-attention" data-home-panel="attention" icon="bell" :title="__('dashboard.attention')">
        @foreach ($groups as $group)
            @foreach ($group['items'] as $item)
                <x-lynx-admin::home.row :url="$item['url']" :title="$item['title']" data-attention="{{ $group['kind'] }}">
                    {{ $item['detail'] }}
                    @if ($item['badge'] !== null)
                        <x-lynx-admin::ui.badge tone="danger" class="ms-1 align-middle">{{ $item['badge'] }}</x-lynx-admin::ui.badge>
                    @endif
                    @if ($item['aside'] !== null)
                        <x-slot:aside>{{ $item['aside'] }}</x-slot:aside>
                    @endif
                </x-lynx-admin::home.row>
            @endforeach
            @if ($group['total'] > count($group['items']))
                <li class="border-b py-2.5" data-attention-more="{{ $group['kind'] }}" data-attention-total="{{ $group['total'] }}">
                    <a href="{{ $group['url'] }}" class="text-muted-foreground hover:text-foreground focus-visible:ring-ring/50 rounded-sm text-sm underline underline-offset-4 outline-none focus-visible:ring-[3px]">{{ trans_choice('dashboard.more.'.$group['kind'], $group['total']) }}</a>
                </li>
            @endif
        @endforeach
    </x-lynx-admin::home.section>
@endif
