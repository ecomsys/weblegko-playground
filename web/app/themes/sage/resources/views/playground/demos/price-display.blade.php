@php
$c = app(\App\Content\ContentRepository::class)->demo('price-display');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic-price" :title="$c['examples']['basic-price']['title']" :description="$c['examples']['basic-price']['description'] ?? null" :note="$c['examples']['basic-price']['note'] ?? null">
    <x-slot:preview>
      <x-ui::price-display :price="79.99" :original="99.99" currency="USD" locale="en_US" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::price-display :price="79.99" :original="99.99" currency="USD" locale="en_US" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="variants" :title="$c['examples']['variants']['title']" :description="$c['examples']['variants']['description'] ?? null" :note="$c['examples']['variants']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-col gap-5">
        <x-ui::price-display :price="49.5" :original="65" currency="USD" locale="en_US" variant="default" />
        <x-ui::price-display :price="49.5" :original="65" currency="USD" locale="en_US" variant="compact" />
        <x-ui::price-display :price="49.5" :original="65" currency="USD" locale="en_US" variant="inline" suffix="/ month" tax="Billed monthly" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::price-display :price="49.5" :original="65" variant="default" />
<x-ui::price-display :price="49.5" :original="65" variant="compact" />
<x-ui::price-display :price="49.5" :original="65" variant="inline" suffix="/ month" tax="Billed monthly" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="sizes" :title="$c['examples']['sizes']['title']" :description="$c['examples']['sizes']['description'] ?? null" :note="$c['examples']['sizes']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-col gap-4">
        <x-ui::price-display :price="19.99" :original="29.99" currency="USD" locale="en_US" size="sm" />
        <x-ui::price-display :price="19.99" :original="29.99" currency="USD" locale="en_US" size="default" />
        <x-ui::price-display :price="19.99" :original="29.99" currency="USD" locale="en_US" size="lg" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::price-display :price="19.99" :original="29.99" size="sm" />
<x-ui::price-display :price="19.99" :original="29.99" size="default" />
<x-ui::price-display :price="19.99" :original="29.99" size="lg" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="localized" :title="$c['examples']['localized']['title']" :description="$c['examples']['localized']['description'] ?? null" :note="$c['examples']['localized']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-col gap-4">
        <x-ui::price-display :price="1299" :original="1499" currency="EUR" locale="de_DE" />
        <x-ui::price-display :price="4990" :original="5990" currency="RUB" locale="ru_RU" />
        <x-ui::price-display :price="12800" :original="15000" currency="JPY" locale="ja_JP" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::price-display :price="1299" :original="1499" currency="EUR" locale="de_DE" />
<x-ui::price-display :price="4990" :original="5990" currency="RUB" locale="ru_RU" />
<x-ui::price-display :price="12800" :original="15000" currency="JPY" locale="ja_JP" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="suffix-tax" :title="$c['examples']['suffix-tax']['title']" :description="$c['examples']['suffix-tax']['description'] ?? null" :note="$c['examples']['suffix-tax']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-col gap-5">
        <x-ui::price-display :price="29.5" :original="39" currency="USD" locale="en_US" suffix="/ month" tax="Taxes calculated at checkout." />
        <x-ui::price-display :price="50" :original="100" currency="USD" locale="en_US" discount-label="Save 50" />
        <x-ui::price-display :price="75" :original="75" currency="USD" locale="en_US" :show-discount="false" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::price-display :price="29.5" :original="39" suffix="/ month" tax="Taxes calculated at checkout." />
<x-ui::price-display :price="50" :original="100" discount-label="Save 50" />
<x-ui::price-display :price="75" :original="75" :show-discount="false" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'price-display',
  'title' => 'x-ui::price-display',
  'props' => [
    ['class', 'string', '—'],
    ['price', 'float|int|string', '0'],
    ['original', 'float|int|string|null', 'null'],
    ['currency', 'string', 'USD'],
    ['locale', 'string|null', 'null'],
    ['suffix', 'string|null', 'null'],
    ['tax', 'string|null', 'null'],
    ['showDiscount', 'bool', 'true'],
    ['discountLabel', 'string|null', 'null'],
    ['variant', 'string', 'default'],
    ['size', 'string', 'default'],
  ],
  'events' => [],
  'slots' => [
    ['—'],
  ],
])
</div>
