{{-- One page or file of the admin home's popular lists: its count, its languages' counts, and its share of the first row as a bar. --}}
@php($format = fn (int $number): string => \Illuminate\Support\Number::format($number, locale: app()->getLocale()))
<x-lynx-admin::home.row :url="$row['url']" :title="$row['title']" data-stats-row="{{ $row['id'] }}" data-stats-total="{{ $row['total'] }}">
    @foreach ($row['subjects'] as $subject => $total)
        <span class="me-2 text-xs" data-stats-subject="{{ $subject }}"><span class="text-foreground font-medium uppercase">{{ $subject }}</span> {{ $format($total) }}</span>
    @endforeach
    {{-- BlatUI's meter, drawn with the admin's own classes. --}}
    <span class="bg-muted mt-1 block h-1.5 w-full overflow-hidden rounded-full" aria-hidden="true">
        <span class="bg-primary block h-full rounded-full" style="width: {{ $row['share'] }}%"></span>
    </span>
    <x-slot:aside>{{ $format($row['total']) }}</x-slot:aside>
</x-lynx-admin::home.row>
