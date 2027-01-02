@php
$c = app(\App\Content\ContentRepository::class)->demo('gallery');
$img = function (string $label, string $from, string $to): string {
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="450" viewBox="0 0 800 450"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="' . $from . '"/><stop offset="1" stop-color="' . $to . '"/></linearGradient></defs><rect width="800" height="450" fill="url(#g)"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="white" font-family="Arial, sans-serif" font-size="44" font-weight="700">' . $label . '</text></svg>';
    return 'data:image/svg+xml;base64,' . base64_encode($svg);
};
$gallery = [
    ['src' => $img('Mountain lake', '#0ea5e9', '#1d4ed8'), 'alt' => 'Mountain lake', 'caption' => 'Mountain lake at sunrise'],
    ['src' => $img('Forest path', '#10b981', '#047857'), 'alt' => 'Forest path', 'caption' => 'Forest path in summer'],
    ['src' => $img('Coastline', '#f59e0b', '#b45309'), 'alt' => 'Coastline', 'caption' => 'Coastline at sunset'],
];
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic-gallery" :title="$c['examples']['basic-gallery']['title']" :description="$c['examples']['basic-gallery']['description'] ?? null" :note="$c['examples']['basic-gallery']['note'] ?? null">
    <x-slot:preview>
      <x-ui::gallery :images="$gallery" class="max-w-xl" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::gallery :images="[
  ['src' => '/images/lake.jpg', 'alt' => 'Mountain lake', 'caption' => 'Mountain lake at sunrise'],
  ['src' => '/images/forest.jpg', 'alt' => 'Forest path', 'caption' => 'Forest path in summer'],
  ['src' => '/images/coast.jpg', 'alt' => 'Coastline', 'caption' => 'Coastline at sunset'],
]" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="vertical-thumbnails" :title="$c['examples']['vertical-thumbnails']['title']" :description="$c['examples']['vertical-thumbnails']['description'] ?? null" :note="$c['examples']['vertical-thumbnails']['note'] ?? null">
    <x-slot:preview>
      <x-ui::gallery :images="$gallery" orientation="vertical" class="max-w-xl" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::gallery :images="$images" orientation="vertical" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="lightbox-integration" :title="$c['examples']['lightbox-integration']['title']" :description="$c['examples']['lightbox-integration']['description'] ?? null" :note="$c['examples']['lightbox-integration']['note'] ?? null">
    <x-slot:preview>
      <x-ui::gallery :images="$gallery" :lightbox="true" class="max-w-xl" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::gallery :images="$images" :lightbox="true" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="compact-gallery" :title="$c['examples']['compact-gallery']['title']" :description="$c['examples']['compact-gallery']['description'] ?? null" :note="$c['examples']['compact-gallery']['note'] ?? null">
    <x-slot:preview>
      <div class="grid gap-4 sm:grid-cols-2">
        <x-ui::gallery :images="$gallery" :captions="false" :thumbnails="false" />
        <x-ui::gallery :images="$gallery" :loop="false" :captions="false" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::gallery :images="$images" :captions="false" :thumbnails="false" />
<x-ui::gallery :images="$images" :loop="false" :captions="false" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'gallery',
  'title' => 'x-ui::gallery',
  'props' => [
    ['class', 'string', '—'],
    ['images', 'array', '[]'],
    ['orientation', 'string', 'horizontal'],
    ['initial', 'int', '0'],
    ['loop', 'bool', 'true'],
    ['captions', 'bool', 'true'],
    ['thumbnails', 'bool', 'true'],
    ['lightbox', 'bool', 'false'],
    ['label', 'string', 'Image gallery'],
  ],
  'events' => [
    ['ui-gallery-change', '{ index: number }'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>
