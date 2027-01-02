@php
$c = app(\App\Content\ContentRepository::class)->demo('product-badge');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="statuses" :title="$c['examples']['statuses']['title']" :description="$c['examples']['statuses']['description'] ?? null" :note="$c['examples']['statuses']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-wrap gap-2">
        <x-ui::product-badge status="new" />
        <x-ui::product-badge status="bestseller" />
        <x-ui::product-badge status="sale" />
        <x-ui::product-badge status="featured" />
        <x-ui::product-badge status="out-of-stock" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::product-badge status="new" />
<x-ui::product-badge status="bestseller" />
<x-ui::product-badge status="sale" />
<x-ui::product-badge status="featured" />
<x-ui::product-badge status="out-of-stock" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="sizes" :title="$c['examples']['sizes']['title']" :description="$c['examples']['sizes']['description'] ?? null" :note="$c['examples']['sizes']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-3">
        <x-ui::product-badge status="new" size="sm" />
        <x-ui::product-badge status="new" size="default" />
        <x-ui::product-badge status="new" size="lg" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::product-badge status="new" size="sm" />
<x-ui::product-badge status="new" size="default" />
<x-ui::product-badge status="new" size="lg" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="custom" :title="$c['examples']['custom']['title']" :description="$c['examples']['custom']['description'] ?? null" :note="$c['examples']['custom']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-wrap gap-2">
        <x-ui::product-badge status="custom" label="Eco" variant="success" icon="leaf" />
        <x-ui::product-badge status="custom" label="Limited" variant="featured" icon="sparkles" />
        <x-ui::product-badge status="custom" label="Sold out" variant="outline" icon="x-circle" />
        <x-ui::product-badge status="custom" label="Local" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::product-badge status="custom" label="Eco" variant="success" icon="leaf" />
<x-ui::product-badge status="custom" label="Limited" variant="featured" icon="sparkles" />
<x-ui::product-badge status="custom" label="Sold out" variant="outline" icon="x-circle" />
<x-ui::product-badge status="custom" label="Local" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="override" :title="$c['examples']['override']['title']" :description="$c['examples']['override']['description'] ?? null" :note="$c['examples']['override']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-wrap gap-2">
        <x-ui::product-badge status="sale" label="20% off" />
        <x-ui::product-badge status="featured" variant="default" />
        <x-ui::product-badge status="out-of-stock" icon="clock-3" label="Back soon" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::product-badge status="sale" label="20% off" />
<x-ui::product-badge status="featured" variant="default" />
<x-ui::product-badge status="out-of-stock" icon="clock-3" label="Back soon" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'product-badge',
  'title' => 'x-ui::product-badge',
  'props' => [
    ['class', 'string', '—'],
    ['status', 'string', 'custom'],
    ['label', 'string|null', 'null'],
    ['variant', 'string|null', 'null'],
    ['icon', 'string|null', 'null'],
    ['size', 'string', 'default'],
  ],
  'events' => [],
  'slots' => [
    ['—'],
  ],
])
</div>
