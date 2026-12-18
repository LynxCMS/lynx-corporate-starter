{{-- The admin home's list of scheduled changes still to come (App\Dashboard\Schedules). Hidden when there are none. --}}
<x-lynx-admin::home.section id="home-scheduled" data-home-panel="scheduled" icon="calendar-clock"
    :href="route('lynx.admin.pages', ['filter' => 'scheduled'])" :title="__('lynx-admin::home.upcoming.title')">
    @foreach (app(\App\Dashboard\Schedules::class)->upcoming() as $entry)
        <x-lynx-admin::home.row :url="$entry['url']" :title="$entry['title']" data-upcoming="{{ $entry['id'] }}">
            {{ $entry['what'] }}
            <x-slot:aside><time datetime="{{ $entry['at'] }}">{{ $entry['date'] }}</time></x-slot:aside>
            <x-slot:aside-below>{{ $entry['when'] }}</x-slot:aside-below>
        </x-lynx-admin::home.row>
    @endforeach
</x-lynx-admin::home.section>
