@php
$c = app(\App\Content\ContentRepository::class)->demo('video-player');
$svg = '<svg xmlns="http://www.w3.org/2000/svg" width="1280" height="720" viewBox="0 0 1280 720"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#0ea5e9"/><stop offset="1" stop-color="#1e1b4b"/></linearGradient></defs><rect width="1280" height="720" fill="url(#g)"/><circle cx="640" cy="360" r="96" fill="rgba(255,255,255,0.2)"/><path d="M600 310 L700 360 L600 410 Z" fill="white"/><text x="50%" y="78%" dominant-baseline="middle" text-anchor="middle" fill="white" font-family="Arial, sans-serif" font-size="34" font-weight="700">Video Player</text></svg>';
$poster = 'data:image/svg+xml;base64,' . base64_encode($svg);
$video = 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4';
$captions = 'data:text/vtt;base64,' . base64_encode("WEBVTT\n\n00:00:00.000 --> 00:00:05.000\nDemo captions.\n");
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic" :title="$c['examples']['basic']['title']" :description="$c['examples']['basic']['description'] ?? null" :note="$c['examples']['basic']['note'] ?? null">
    <x-slot:preview>
      <x-ui::video-player :src="$video" :poster="$poster" type="video/mp4" title="Demo video" caption="Local demo video generated for the Playground." class="max-w-2xl" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::video-player
  src="/videos/demo.webm"
  poster="/images/poster.jpg"
  type="video/webm"
  title="Demo video"
  caption="Sample video."
/>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="tracks" :title="$c['examples']['tracks']['title']" :description="$c['examples']['tracks']['description'] ?? null" :note="$c['examples']['tracks']['note'] ?? null">
    <x-slot:preview>
      <x-ui::video-player :src="$video" :poster="$poster" type="video/mp4" title="Video with captions" loop muted
        :tracks="[['src' => $captions, 'kind' => 'subtitles', 'srclang' => 'en', 'label' => 'English', 'default' => true]]"
        caption="Track element with a local WebVTT file."
        class="max-w-2xl" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::video-player
  src="/videos/demo.webm"
  poster="/images/poster.jpg"
  title="Video with captions"
  loop
  muted
  :tracks="[
    ['src' => '/captions.vtt', 'kind' => 'subtitles', 'srclang' => 'en', 'label' => 'English', 'default' => true],
  ]"
/>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="no-controls" :title="$c['examples']['no-controls']['title']" :description="$c['examples']['no-controls']['description'] ?? null" :note="$c['examples']['no-controls']['note'] ?? null">
    <x-slot:preview>
      <div class="flex max-w-2xl flex-col gap-3"
        x-data="{ last: 'Click the video to play or pause it.' }"
        x-on:ui-video-play="last = 'ui-video-play: ' + JSON.stringify($event.detail)"
        x-on:ui-video-pause="last = 'ui-video-pause: ' + JSON.stringify($event.detail)"
        x-on:ui-video-ended="last = 'ui-video-ended: ' + JSON.stringify($event.detail)">
        <x-ui::video-player :src="$video" :poster="$poster" type="video/mp4" title="Click to play" :controls="false" aspect="square" class="max-w-md" />
        <p class="rounded-lg border border-border bg-muted/40 p-3 font-mono text-xs break-all text-muted-foreground" x-text="last"></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div
  x-data="{ last: '' }"
  x-on:ui-video-play="last = 'play'"
  x-on:ui-video-pause="last = 'pause'"
>
  <x-ui::video-player
    src="/videos/demo.webm"
    poster="/images/poster.jpg"
    :controls="false"
    aspect="square"
  />
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'video-player',
  'title' => 'x-ui::video-player',
  'props' => [
    ['class', 'string', '—'],
    ['src', 'string', '—'],
    ['poster', 'string|null', 'null'],
    ['type', 'string', 'video/mp4'],
    ['autoplay', 'bool', 'false'],
    ['muted', 'bool', 'false'],
    ['loop', 'bool', 'false'],
    ['controls', 'bool', 'true'],
    ['playsinline', 'bool', 'true'],
    ['preload', 'string', 'metadata'],
    ['title', 'string|null', 'null'],
    ['caption', 'string|null', 'null'],
    ['tracks', 'array', '[]'],
    ['aspect', 'string', 'video'],
    ['label', 'string|null', 'null'],
  ],
  'events' => [
    ['ui-video-play', '{ src, currentTime, duration, muted, paused }'],
    ['ui-video-pause', '{ src, currentTime, duration, muted, paused }'],
    ['ui-video-ended', '{ src, currentTime, duration, muted, paused }'],
    ['ui-video-ready', '{ src, currentTime, duration, muted, paused }'],
    ['ui-video-error', '{ src, currentTime, duration, muted, paused }'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>
