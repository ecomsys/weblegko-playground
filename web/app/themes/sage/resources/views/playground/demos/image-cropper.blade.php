@php
$c = app(\App\Content\ContentRepository::class)->demo('image-cropper');
$svg = '<svg xmlns="http://www.w3.org/2000/svg" width="900" height="600" viewBox="0 0 900 600"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#0ea5e9"/><stop offset="1" stop-color="#7c3aed"/></linearGradient></defs><rect width="900" height="600" fill="url(#g)"/><circle cx="690" cy="130" r="64" fill="rgba(255,255,255,0.35)"/><path d="M0 500 L260 320 L440 440 L630 250 L900 490 L900 600 L0 600 Z" fill="rgba(0,0,0,0.22)"/><text x="50%" y="46%" dominant-baseline="middle" text-anchor="middle" fill="white" font-family="Arial, sans-serif" font-size="44" font-weight="700">Crop me</text></svg>';
$photo = 'data:image/svg+xml;base64,' . base64_encode($svg);
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic" :title="$c['examples']['basic']['title']" :description="$c['examples']['basic']['description'] ?? null" :note="$c['examples']['basic']['note'] ?? null">
    <x-slot:preview>
      <div class="flex max-w-2xl flex-col gap-3"
        x-data="{ last: 'Drag the crop area or its corner handles.' }"
        x-on:ui-image-cropper-change="last = 'ui-image-cropper-change: ' + JSON.stringify($event.detail)">
        <x-ui::image-cropper :src="$photo" alt="Mountain landscape" aspect="free" />
        <p class="rounded-lg border border-border bg-muted/40 p-3 font-mono text-xs break-all text-muted-foreground" x-text="last"></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ last: '' }" x-on:ui-image-cropper-change="last = JSON.stringify($event.detail)">
  <x-ui::image-cropper src="/images/photo.jpg" alt="Mountain landscape" aspect="free" />
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="aspect" :title="$c['examples']['aspect']['title']" :description="$c['examples']['aspect']['description'] ?? null" :note="$c['examples']['aspect']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::image-cropper :src="$photo" alt="Mountain landscape" aspect="16/9" :initial="['x' => 15, 'y' => 15, 'width' => 70, 'height' => 50]" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::image-cropper
  src="/images/photo.jpg"
  alt="Mountain landscape"
  aspect="16/9"
  :initial="['x' => 15, 'y' => 15, 'width' => 70, 'height' => 50]"
/>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="square-disabled" :title="$c['examples']['square-disabled']['title']" :description="$c['examples']['square-disabled']['description'] ?? null" :note="$c['examples']['square-disabled']['note'] ?? null">
    <x-slot:preview>
      <div class="grid max-w-2xl gap-4 sm:grid-cols-2">
        <x-ui::image-cropper :src="$photo" alt="Square crop" aspect="1" :show-grid="false" />
        <x-ui::image-cropper :src="$photo" alt="Disabled crop" disabled label="Crop is locked" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::image-cropper src="/images/photo.jpg" aspect="1" :show-grid="false" />
<x-ui::image-cropper src="/images/photo.jpg" disabled label="Crop is locked" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'image-cropper',
  'title' => 'x-ui::image-cropper',
  'props' => [
    ['class', 'string', '—'],
    ['src', 'string', '—'],
    ['alt', 'string', 'Image to crop'],
    ['aspect', 'string', 'free'],
    ['initial', 'array', '[]'],
    ['showGrid', 'bool', 'true'],
    ['disabled', 'bool', 'false'],
    ['label', 'string', 'Crop area'],
    ['minSize', 'int|float', '10'],
  ],
  'events' => [
    ['ui-image-cropper-change', '{ x, y, width, height } (percent of the frame)'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>
