@php
$c = app(\App\Content\ContentRepository::class)->demo('product-comparison');
$photo = function (string $label, string $from, string $to): string {
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="600" viewBox="0 0 600 600"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="' . $from . '"/><stop offset="1" stop-color="' . $to . '"/></linearGradient></defs><rect width="600" height="600" fill="url(#g)"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="white" font-family="Arial, sans-serif" font-size="42" font-weight="700">' . $label . '</text></svg>';
    return 'data:image/svg+xml;base64,' . base64_encode($svg);
};
$products = [
    [
        'id' => 'trail-1',
        'title' => 'Trail One',
        'url' => '/components/product-comparison/',
        'image' => $photo('Trail One', '#0ea5e9', '#0f172a'),
        'price' => 79.99,
        'original' => 99.99,
        'currency' => 'USD',
        'locale' => 'en_US',
        'rating' => 4.5,
        'reviewCount' => 24,
        'stock' => 'in-stock',
        'description' => 'Lightweight shoe for fast trails.',
        'attributes' => ['brand' => 'Acme', 'material' => 'Mesh', 'weight' => '240 g', 'warranty' => '2 years'],
    ],
    [
        'id' => 'trail-2',
        'title' => 'Trail Two',
        'image' => $photo('Trail Two', '#14b8a6', '#134e4a'),
        'price' => 89.0,
        'currency' => 'USD',
        'locale' => 'en_US',
        'rating' => 4.8,
        'reviewCount' => 64,
        'stock' => 'low-stock',
        'stockQuantity' => 3,
        'description' => 'More cushioning for long distances.',
        'attributes' => ['brand' => 'Acme', 'material' => 'Leather', 'weight' => '280 g', 'warranty' => '2 years'],
    ],
    [
        'id' => 'trail-3',
        'title' => 'Trail Three',
        'image' => $photo('Trail Three', '#6366f1', '#1e1b4b'),
        'price' => 69.0,
        'currency' => 'USD',
        'locale' => 'en_US',
        'rating' => 4.0,
        'reviewCount' => 7,
        'stock' => 'out-of-stock',
        'description' => 'Entry-level model, currently unavailable.',
        'attributes' => ['brand' => 'North', 'material' => 'Mesh', 'weight' => '260 g', 'warranty' => '1 year'],
    ],
];
$specs = [
    ['key' => 'brand', 'label' => 'Brand'],
    ['key' => 'material', 'label' => 'Material'],
    ['key' => 'weight', 'label' => 'Weight'],
    ['key' => 'warranty', 'label' => 'Warranty'],
];
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic" :title="$c['examples']['basic']['title']" :description="$c['examples']['basic']['description'] ?? null" :note="$c['examples']['basic']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-col gap-3"
        x-data="{ last: 'Remove a product column to see events.' }"
        x-on:ui-comparison-remove="last = 'ui-comparison-remove: ' + JSON.stringify($event.detail)"
        x-on:ui-comparison-change="last = 'ui-comparison-change: ' + JSON.stringify($event.detail)">
        <x-ui::product-comparison :products="$products" :specs="$specs" />
        <p class="rounded-lg border border-border bg-muted/40 p-3 font-mono text-xs break-all text-muted-foreground" x-text="last"></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::product-comparison
  :products="$products"
  :specs="[
    ['key' => 'brand', 'label' => 'Brand'],
    ['key' => 'weight', 'label' => 'Weight'],
  ]"
/>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="no-highlight" :title="$c['examples']['no-highlight']['title']" :description="$c['examples']['no-highlight']['description'] ?? null" :note="$c['examples']['no-highlight']['note'] ?? null">
    <x-slot:preview>
      <x-ui::product-comparison :products="array_slice($products, 0, 2)" :specs="$specs" :removable="false" :highlight-differences="false" label="Two products" price-label="Our price" rating-label="Score" stock-label="Status" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::product-comparison
  :products="$products"
  :specs="$specs"
  :removable="false"
  :highlight-differences="false"
  price-label="Our price"
  rating-label="Score"
  stock-label="Status"
/>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="empty" :title="$c['examples']['empty']['title']" :description="$c['examples']['empty']['description'] ?? null" :note="$c['examples']['empty']['note'] ?? null">
    <x-slot:preview>
      <x-ui::product-comparison :products="[]" empty-label="Select at least two products to compare." />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::product-comparison :products="[]" empty-label="Select at least two products to compare." />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'product-comparison',
  'title' => 'x-ui::product-comparison',
  'props' => [
    ['class', 'string', '—'],
    ['products', 'array', '[]'],
    ['specs', 'array', '[]'],
    ['label', 'string', 'Product comparison'],
    ['removable', 'bool', 'true'],
    ['highlightDifferences', 'bool', 'true'],
    ['emptyLabel', 'string|null', 'null'],
    ['priceLabel', 'string', 'Price'],
    ['ratingLabel', 'string', 'Rating'],
    ['stockLabel', 'string', 'Availability'],
    ['removeLabel', 'string', 'Remove product'],
    ['productLabel', 'string', 'Product'],
    ['imageLabel', 'string', 'Image'],
  ],
  'events' => [
    ['ui-comparison-remove', '{ index, id, remaining }'],
    ['ui-comparison-change', '{ removed, remaining }'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>
