@php
$c = app(\App\Content\ContentRepository::class)->demo('stock-indicator');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="statuses" :title="$c['examples']['statuses']['title']" :description="$c['examples']['statuses']['description'] ?? null" :note="$c['examples']['statuses']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-x-6 gap-y-3">
        <x-ui::stock-indicator status="in-stock" />
        <x-ui::stock-indicator status="low-stock" />
        <x-ui::stock-indicator status="out-of-stock" />
        <x-ui::stock-indicator status="preorder" />
        <x-ui::stock-indicator status="backorder" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::stock-indicator status="in-stock" />
<x-ui::stock-indicator status="low-stock" />
<x-ui::stock-indicator status="out-of-stock" />
<x-ui::stock-indicator status="preorder" />
<x-ui::stock-indicator status="backorder" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="quantity-auto" :title="$c['examples']['quantity-auto']['title']" :description="$c['examples']['quantity-auto']['description'] ?? null" :note="$c['examples']['quantity-auto']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-col gap-3">
        <x-ui::stock-indicator status="in-stock" :quantity="42" :show-quantity="true" />
        <x-ui::stock-indicator status="in-stock" :quantity="3" :show-quantity="true" />
        <x-ui::stock-indicator status="in-stock" :quantity="0" />
        <x-ui::stock-indicator status="low-stock" :quantity="2" :show-quantity="true" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::stock-indicator :quantity="42" :show-quantity="true" />
<x-ui::stock-indicator :quantity="3" :show-quantity="true" />
<x-ui::stock-indicator :quantity="0" />
<x-ui::stock-indicator status="low-stock" :quantity="2" :show-quantity="true" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="sizes-custom" :title="$c['examples']['sizes-custom']['title']" :description="$c['examples']['sizes-custom']['description'] ?? null" :note="$c['examples']['sizes-custom']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-x-6 gap-y-3">
        <x-ui::stock-indicator status="in-stock" size="sm" />
        <x-ui::stock-indicator status="in-stock" size="default" />
        <x-ui::stock-indicator status="in-stock" size="lg" />
        <x-ui::stock-indicator status="out-of-stock" label="Sold out" />
        <x-ui::stock-indicator status="low-stock" :quantity="4" :low-threshold="5" label="Almost gone" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::stock-indicator status="in-stock" size="sm" />
<x-ui::stock-indicator status="in-stock" size="lg" />
<x-ui::stock-indicator status="out-of-stock" label="Sold out" />
<x-ui::stock-indicator status="low-stock" :quantity="4" :low-threshold="5" label="Almost gone" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'stock-indicator',
  'title' => 'x-ui::stock-indicator',
  'props' => [
    ['class', 'string', '—'],
    ['status', 'string', 'in-stock'],
    ['quantity', 'int|null', 'null'],
    ['lowThreshold', 'int', '5'],
    ['showQuantity', 'bool', 'false'],
    ['label', 'string|null', 'null'],
    ['size', 'string', 'default'],
  ],
  'events' => [],
  'slots' => [
    ['—'],
  ],
])
</div>
