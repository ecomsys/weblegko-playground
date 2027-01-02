@php
$c = app(\App\Content\ContentRepository::class)->demo('product-card');
$photo = function (string $label, string $from, string $to, int $w = 900, int $h = 900): string {
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $w . '" height="' . $h . '" viewBox="0 0 ' . $w . ' ' . $h . '"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="' . $from . '"/><stop offset="1" stop-color="' . $to . '"/></linearGradient></defs><rect width="' . $w . '" height="' . $h . '" fill="url(#g)"/><circle cx="' . ($w * 0.75) . '" cy="' . ($h * 0.2) . '" r="' . ($w * 0.08) . '" fill="rgba(255,255,255,0.35)"/><path d="M0 ' . ($h * 0.82) . ' L' . ($w * 0.3) . ' ' . ($h * 0.5) . ' L' . ($w * 0.5) . ' ' . ($h * 0.7) . ' L' . ($w * 0.7) . ' ' . ($h * 0.45) . ' L' . $w . ' ' . ($h * 0.8) . ' L' . $w . ' ' . $h . ' L0 ' . $h . ' Z" fill="rgba(0,0,0,0.22)"/><text x="50%" y="46%" dominant-baseline="middle" text-anchor="middle" fill="white" font-family="Arial, sans-serif" font-size="' . ($w * 0.055) . '" font-weight="700">' . $label . '</text></svg>';
    return 'data:image/svg+xml;base64,' . base64_encode($svg);
};
$shoe1 = $photo('Trail Shoe', '#0ea5e9', '#334155');
$shoe2 = $photo('Trail Shoe 2', '#14b8a6', '#0f172a');
$shoe3 = $photo('Trail Shoe 3', '#6366f1', '#1e1b4b');
$jacket = $photo('Rain Jacket', '#f59e0b', '#7c2d12');
$pack = $photo('Day Pack', '#10b981', '#064e3b');
$camp = $photo('Camp Mug', '#ef4444', '#7f1d1d');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic" :title="$c['examples']['basic']['title']" :description="$c['examples']['basic']['description'] ?? null" :note="$c['examples']['basic']['note'] ?? null">
    <x-slot:preview>
      <div class="flex max-w-md flex-col gap-3"
        x-data="{ last: 'Interact with the card: gallery, wishlist, add to cart.' }"
        x-on:ui-add-to-cart="last = 'ui-add-to-cart: ' + JSON.stringify($event.detail); setTimeout(() => window.dispatchEvent(new CustomEvent('ui-add-to-cart-result', { detail: { productId: 'trail-shoe', state: 'success' } })), 700)"
        x-on:ui-add-to-cart-result.window="last = 'ui-add-to-cart-result: ' + JSON.stringify($event.detail)"
        x-on:ui-wishlist-change="last = 'ui-wishlist-change: ' + JSON.stringify($event.detail)"
        x-on:ui-gallery-change="last = 'ui-gallery-change: ' + JSON.stringify($event.detail)">
        <x-ui::product-card
          product-id="trail-shoe"
          title="Trail Running Shoe"
          url="/components/product-card/"
          description="Lightweight shoe with a grippy outsole for mixed terrain."
          :images="[$shoe1, $shoe2, $shoe3]"
          :price="79.99"
          :original="99.99"
          currency="USD"
          locale="en_US"
          :badges="[['status' => 'sale'], ['status' => 'new']]"
          :rating="4.5"
          :review-count="24"
          stock="low-stock"
          :stock-quantity="2" />
        <p class="rounded-lg border border-border bg-muted/40 p-3 font-mono text-xs break-all text-muted-foreground" x-text="last"></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::product-card
  product-id="trail-shoe"
  title="Trail Running Shoe"
  url="/product/trail-shoe"
  description="Lightweight shoe with a grippy outsole for mixed terrain."
  :images="[$main, $side, $detail]"
  :price="79.99"
  :original="99.99"
  :badges="[['status' => 'sale'], ['status' => 'new']]"
  :rating="4.5"
  :review-count="24"
  stock="low-stock"
  :stock-quantity="2"
/>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="grid" :title="$c['examples']['grid']['title']" :description="$c['examples']['grid']['description'] ?? null" :note="$c['examples']['grid']['note'] ?? null">
    <x-slot:preview>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <x-ui::product-card title="Rain Jacket" :images="[$jacket]" :price="129" :original="159" currency="EUR" locale="de_DE" :badges="[['status' => 'sale']]" :rating="4.8" :review-count="64" stock="in-stock" :stock-quantity="18" product-id="jacket" />
        <x-ui::product-card title="Day Pack 20L" :images="[$pack]" :price="59" currency="USD" locale="en_US" :badges="[['status' => 'bestseller']]" :rating="4.2" :review-count="11" stock="in-stock" :wishlist="true" product-id="pack" />
        <x-ui::product-card title="Camp Mug" :images="[$camp]" :price="18" currency="USD" locale="en_US" :badges="[['status' => 'out-of-stock']]" :rating="3.5" :review-count="4" stock="out-of-stock" product-id="mug" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
  <x-ui::product-card title="Rain Jacket" :images="[$jacket]" :price="129" :original="159" stock="in-stock" />
  <x-ui::product-card title="Day Pack 20L" :images="[$pack]" :price="59" stock="in-stock" :wishlist="true" />
  <x-ui::product-card title="Camp Mug" :images="[$mug]" :price="18" stock="out-of-stock" :badges="['out-of-stock']" />
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="minimal" :title="$c['examples']['minimal']['title']" :description="$c['examples']['minimal']['description'] ?? null" :note="$c['examples']['minimal']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-sm">
        <x-ui::product-card
          title="Everyday Tote"
          description="Simple card without badges, wishlist, stock or add to cart."
          :images="[$shoe2]"
          :price="35"
          currency="USD"
          locale="en_US"
          :show-stock="false"
          :show-wishlist="false"
          :show-quick-add="false" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::product-card
  title="Everyday Tote"
  description="Simple card without extra actions."
  :images="[$image]"
  :price="35"
  :show-stock="false"
  :show-wishlist="false"
  :show-quick-add="false"
/>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'product-card',
  'title' => 'x-ui::product-card',
  'props' => [
    ['class', 'string', '—'],
    ['productId', 'string|null', 'null'],
    ['title', 'string', '—'],
    ['url', 'string|null', 'null'],
    ['description', 'string|null', 'null'],
    ['images', 'array', '[]'],
    ['price', 'number|null', 'null'],
    ['original', 'number|null', 'null'],
    ['currency', 'string', 'USD'],
    ['locale', 'string|null', 'null'],
    ['suffix', 'string|null', 'null'],
    ['tax', 'string|null', 'null'],
    ['badges', 'array', '[]'],
    ['rating', 'float|null', 'null'],
    ['reviewCount', 'int|null', 'null'],
    ['stock', 'string', 'in-stock'],
    ['stockQuantity', 'int|null', 'null'],
    ['showStock', 'bool', 'true'],
    ['showWishlist', 'bool', 'true'],
    ['showQuickAdd', 'bool', 'true'],
    ['wishlist', 'bool', 'false'],
    ['addToCartLabel', 'string', 'Add to cart'],
    ['addedLabel', 'string', 'Added to cart'],
    ['wishlistLabel', 'string', 'Add to wishlist'],
    ['wishlistActiveLabel', 'string', 'Remove from wishlist'],
    ['imagesLabel', 'string', 'Product images'],
  ],
  'events' => [
    ['ui-add-to-cart', '{ productId, quantity } (from Add to Cart Button)'],
    ['ui-wishlist-change', '{ active, productId } (from Wishlist Button)'],
    ['ui-gallery-change', '{ index } (from Gallery)'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>
