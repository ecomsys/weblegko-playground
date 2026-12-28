@php
$c = app(\App\Content\ContentRepository::class)->demo('marker')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="location-markers"
  :title="$c['examples']['location-markers']['title']"
  :description="$c['examples']['location-markers']['description'] ?? null"
  :note="$c['examples']['location-markers']['note'] ?? null"
>
    <x-slot:preview>
<div class="grid gap-3 sm:grid-cols-2">
  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-sky-600 dark:text-sky-400">
      <x-ui::icon name="building-2" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Main office</span>
      <span class="block text-xs text-muted-foreground">Central district, 12 Lenin St.</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-amber-600 dark:text-amber-400">
      <x-ui::icon name="warehouse" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Warehouse 3</span>
      <span class="block text-xs text-muted-foreground">Industrial zone, gate B</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-emerald-600 dark:text-emerald-400">
      <x-ui::icon name="store" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Pickup point</span>
      <span class="block text-xs text-muted-foreground">Shopping center, 1st floor</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-rose-600 dark:text-rose-400">
      <x-ui::icon name="map-pin" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Delivery address</span>
      <span class="block text-xs text-muted-foreground">Apartment 45, entrance 2</span>
    </x-ui::marker-content>
  </x-ui::marker>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-3 sm:grid-cols-2">
  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-sky-600 dark:text-sky-400">
      <x-ui::icon name="building-2" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Main office</span>
      <span class="block text-xs text-muted-foreground">Central district, 12 Lenin St.</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-amber-600 dark:text-amber-400">
      <x-ui::icon name="warehouse" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Warehouse 3</span>
      <span class="block text-xs text-muted-foreground">Industrial zone, gate B</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-emerald-600 dark:text-emerald-400">
      <x-ui::icon name="store" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Pickup point</span>
      <span class="block text-xs text-muted-foreground">Shopping center, 1st floor</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-rose-600 dark:text-rose-400">
      <x-ui::icon name="map-pin" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Delivery address</span>
      <span class="block text-xs text-muted-foreground">Apartment 45, entrance 2</span>
    </x-ui::marker-content>
  </x-ui::marker>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="status-markers"
  :title="$c['examples']['status-markers']['title']"
  :description="$c['examples']['status-markers']['description'] ?? null"
  :note="$c['examples']['status-markers']['note'] ?? null"
>
    <x-slot:preview>
<div class="grid gap-3">
  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-emerald-600 dark:text-emerald-400">
      <x-ui::icon name="check-circle" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Completed</span>
      <span class="block text-xs text-muted-foreground">All required checks passed.</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-sky-600 dark:text-sky-400">
      <x-ui::icon name="loader-2" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">In progress</span>
      <span class="block text-xs text-muted-foreground">Payment is being processed.</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-amber-600 dark:text-amber-400">
      <x-ui::icon name="clock" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Waiting for confirmation</span>
      <span class="block text-xs text-muted-foreground">Customer action is required.</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-orange-600 dark:text-orange-400">
      <x-ui::icon name="alert-triangle" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Needs attention</span>
      <span class="block text-xs text-muted-foreground">Delivery address is incomplete.</span>
    </x-ui::marker-content>
  </x-ui::marker>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-3">
  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-emerald-600 dark:text-emerald-400">
      <x-ui::icon name="check-circle" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Completed</span>
      <span class="block text-xs text-muted-foreground">All required checks passed.</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-sky-600 dark:text-sky-400">
      <x-ui::icon name="loader-2" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">In progress</span>
      <span class="block text-xs text-muted-foreground">Payment is being processed.</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-amber-600 dark:text-amber-400">
      <x-ui::icon name="clock" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Waiting for confirmation</span>
      <span class="block text-xs text-muted-foreground">Customer action is required.</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-orange-600 dark:text-orange-400">
      <x-ui::icon name="alert-triangle" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Needs attention</span>
      <span class="block text-xs text-muted-foreground">Delivery address is incomplete.</span>
    </x-ui::marker-content>
  </x-ui::marker>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="process-steps"
  :title="$c['examples']['process-steps']['title']"
  :description="$c['examples']['process-steps']['description'] ?? null"
  :note="$c['examples']['process-steps']['note'] ?? null"
>
    <x-slot:preview>
<div class="grid gap-2">
  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-emerald-600 dark:text-emerald-400">
      <x-ui::icon name="shopping-cart" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Order created</span>
      <span class="block text-xs text-muted-foreground">Received and validated.</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-emerald-600 dark:text-emerald-400">
      <x-ui::icon name="credit-card" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Payment confirmed</span>
      <span class="block text-xs text-muted-foreground">Funds captured successfully.</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-sky-600 dark:text-sky-400">
      <x-ui::icon name="boxes" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Order is being assembled</span>
      <span class="block text-xs text-muted-foreground">Warehouse is preparing the items.</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-muted-foreground">
      <x-ui::icon name="truck" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Shipped</span>
      <span class="block text-xs text-muted-foreground">Waiting for carrier scan.</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-muted-foreground">
      <x-ui::icon name="check-circle" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Delivered</span>
      <span class="block text-xs text-muted-foreground">Final confirmation is pending.</span>
    </x-ui::marker-content>
  </x-ui::marker>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-2">
  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-emerald-600 dark:text-emerald-400">
      <x-ui::icon name="shopping-cart" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Order created</span>
      <span class="block text-xs text-muted-foreground">Received and validated.</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-emerald-600 dark:text-emerald-400">
      <x-ui::icon name="credit-card" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Payment confirmed</span>
      <span class="block text-xs text-muted-foreground">Funds captured successfully.</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-sky-600 dark:text-sky-400">
      <x-ui::icon name="boxes" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Order is being assembled</span>
      <span class="block text-xs text-muted-foreground">Warehouse is preparing the items.</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-muted-foreground">
      <x-ui::icon name="truck" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Shipped</span>
      <span class="block text-xs text-muted-foreground">Waiting for carrier scan.</span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-muted-foreground">
      <x-ui::icon name="check-circle" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Delivered</span>
      <span class="block text-xs text-muted-foreground">Final confirmation is pending.</span>
    </x-ui::marker-content>
  </x-ui::marker>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="rich-markers"
  :title="$c['examples']['rich-markers']['title']"
  :description="$c['examples']['rich-markers']['description'] ?? null"
  :note="$c['examples']['rich-markers']['note'] ?? null"
>
    <x-slot:preview>
<div class="grid gap-4">
  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-primary">
      <x-ui::icon name="sparkles" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Release notes</span>
      <span class="block text-xs text-muted-foreground">Version 2.4 adds Marker composition examples and clearer status labels.</span>
      <span class="mt-1 flex flex-wrap gap-x-3 gap-y-1 text-xs text-muted-foreground">
        <span>3 changed files</span>
        <span>2 reviewers</span>
        <a href="#">View details</a>
      </span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-primary">
      <x-ui::icon name="file-text" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Invoice #1042</span>
      <span class="block text-xs text-muted-foreground">Paid on 24 December 2026. Delivery is scheduled for the next business day.</span>
      <span class="mt-1 text-xs font-medium text-emerald-600 dark:text-emerald-400">Payment received</span>
    </x-ui::marker-content>
  </x-ui::marker>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-4">
  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-primary">
      <x-ui::icon name="sparkles" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Release notes</span>
      <span class="block text-xs text-muted-foreground">Version 2.4 adds Marker composition examples and clearer status labels.</span>
      <span class="mt-1 flex flex-wrap gap-x-3 gap-y-1 text-xs text-muted-foreground">
        <span>3 changed files</span>
        <span>2 reviewers</span>
        <a href="#">View details</a>
      </span>
    </x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker class="items-start">
    <x-ui::marker-icon class="text-primary">
      <x-ui::icon name="file-text" />
    </x-ui::marker-icon>
    <x-ui::marker-content>
      <span class="block font-medium text-foreground">Invoice #1042</span>
      <span class="block text-xs text-muted-foreground">Paid on 24 December 2026. Delivery is scheduled for the next business day.</span>
      <span class="mt-1 text-xs font-medium text-emerald-600 dark:text-emerald-400">Payment received</span>
    </x-ui::marker-content>
  </x-ui::marker>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="variants"
  :title="$c['examples']['variants']['title']"
  :description="$c['examples']['variants']['description'] ?? null"
  :note="$c['examples']['variants']['note'] ?? null"
>
    <x-slot:preview>
<div class="grid max-w-xl gap-4">
  <x-ui::marker>
    <x-ui::marker-icon>
      <x-ui::icon name="info" />
    </x-ui::marker-icon>
    <x-ui::marker-content>Model switched to Weblegko 4</x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker variant="separator">
    <x-ui::marker-content>Today</x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker variant="border">
    <x-ui::marker-icon>
      <x-ui::icon name="box" />
    </x-ui::marker-icon>
    <x-ui::marker-content>Conversation archived</x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker>
    <x-ui::marker-content>
      Read <a href="#">the documentation</a> for more details.
    </x-ui::marker-content>
  </x-ui::marker>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-xl gap-4">
  <x-ui::marker>
    <x-ui::marker-icon>
      <x-ui::icon name="info" />
    </x-ui::marker-icon>
    <x-ui::marker-content>Model switched to Weblegko 4</x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker variant="separator">
    <x-ui::marker-content>Today</x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker variant="border">
    <x-ui::marker-icon>
      <x-ui::icon name="box" />
    </x-ui::marker-icon>
    <x-ui::marker-content>Conversation archived</x-ui::marker-content>
  </x-ui::marker>

  <x-ui::marker>
    <x-ui::marker-content>
      Read <a href="#">the documentation</a> for more details.
    </x-ui::marker-content>
  </x-ui::marker>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'marker',
  'title' => 'x-ui::marker',
  'props' => [
    ['variant', 'string', 'default'],
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
