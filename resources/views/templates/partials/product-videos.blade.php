{{--
    A product's videos: files uploaded to its videos field, each with its poster and captions,
    and a video from another site in its video address field, shown as a picture that plays the
    video in a dialog. A video address that is no YouTube, Vimeo, Dailymotion or Loom video shows
    nothing.
--}}
@php($videos = $page->video ?? null)
@if (($videos?->count() ?? 0) > 0 || ($page->video_url ?? null))
    <section class="shell pb-14" aria-labelledby="product-videos">
        <h2 id="product-videos" class="eyebrow">{{ __('site.videos') }}</h2>
        <div class="mt-6 grid gap-6 sm:grid-cols-2">
            @foreach ($videos ?? [] as $video)
                <x-lynx-video :video="$video" class="aspect-video w-full bg-ink" />
            @endforeach
            <x-lynx-embed :url="$page->video_url ?? null" as-image :width="1200" sizes="(min-width: 640px) 50vw, 100vw" :title="$page->title" />
        </div>
    </section>
@endif
