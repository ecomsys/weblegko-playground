@php
$c = app(\App\Content\ContentRepository::class)->demo('lightbox');
$img = function (string $label, string $from, string $to): string {
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="900" height="600" viewBox="0 0 900 600"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="' . $from . '"/><stop offset="1" stop-color="' . $to . '"/></linearGradient></defs><rect width="900" height="600" fill="url(#g)"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="white" font-family="Arial, sans-serif" font-size="48" font-weight="700">' . $label . '</text></svg>';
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

  <x-playground.example id="basic-lightbox" :title="$c['examples']['basic-lightbox']['title']" :description="$c['examples']['basic-lightbox']['description'] ?? null" :note="$c['examples']['basic-lightbox']['note'] ?? null">
    <x-slot:preview>
      <x-ui::lightbox :images="$gallery" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::lightbox :images="[
  ['src' => '/images/lake.jpg', 'alt' => 'Mountain lake', 'caption' => 'Mountain lake at sunrise'],
  ['src' => '/images/forest.jpg', 'alt' => 'Forest path', 'caption' => 'Forest path in summer'],
]" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="custom-trigger" :title="$c['examples']['custom-trigger']['title']" :description="$c['examples']['custom-trigger']['description'] ?? null" :note="$c['examples']['custom-trigger']['note'] ?? null">
    <x-slot:preview>
      <x-ui::lightbox :images="$gallery" :initial="1">
        <x-ui::icon name="images" class="size-4" />
        <span>Open photo viewer</span>
      </x-ui::lightbox>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::lightbox :images="$images" :initial="1">
  <x-ui::icon name="images" class="size-4" />
  <span>Open photo viewer</span>
</x-ui::lightbox>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="no-zoom" :title="$c['examples']['no-zoom']['title']" :description="$c['examples']['no-zoom']['description'] ?? null" :note="$c['examples']['no-zoom']['note'] ?? null">
    <x-slot:preview>
      <x-ui::lightbox :images="$gallery" :zoom="false" :captions="false" trigger-label="Open without zoom" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::lightbox :images="$images" :zoom="false" :captions="false" trigger-label="Open without zoom" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="single-image" :title="$c['examples']['single-image']['title']" :description="$c['examples']['single-image']['description'] ?? null" :note="$c['examples']['single-image']['note'] ?? null">
    <x-slot:preview>
      <x-ui::lightbox :images="[$gallery[0]]" trigger-label="Open single image" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::lightbox :images="[$image]" trigger-label="Open single image" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'lightbox',
  'title' => 'x-ui::lightbox',
  'props' => [
    ['class', 'string', '—'],
    ['images', 'array', '[]'],
    ['initial', 'int', '0'],
    ['captions', 'bool', 'true'],
    ['zoom', 'bool', 'true'],
    ['loop', 'bool', 'true'],
    ['open', 'bool', 'false'],
    ['triggerLabel', 'string', 'Open image viewer'],
    ['label', 'string', 'Image viewer'],
  ],
  'events' => [
    ['ui-lightbox-change', '{ open: boolean, index: number }'],
  ],
  'slots' => [
    ['default', 'Trigger content. When empty, the triggerLabel and an icon are shown.'],
  ],
])
</div>
