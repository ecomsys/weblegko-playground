<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Marker is a compact inline annotation: an icon plus one or more lines of content. These examples show location labels, status labels, process steps, richer compositions and the built-in variants. The public API is unchanged: <code>x-ui::marker</code>, <code>x-ui::marker-icon</code> and <code>x-ui::marker-content</code>.
  </p>

  <x-playground.example
    title="Location markers"
    description="Markers for places and delivery points. Each marker keeps the icon and text aligned while the content wraps on narrow screens."
    note="Icons use muted accent colors so the list stays readable in both themes.">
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
    title="Status markers"
    description="Markers can express a state without becoming a large badge. The icon carries the meaning and the text stays concise."
    note="Status colors are paired with dark-mode variants.">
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
    title="Process steps"
    description="A sequence of stages can be shown as a vertical list of markers. Each marker remains small, but the order and icons make the flow clear."
    note="Variant classes are not required here; spacing and icon choice create the sequence.">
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
    title="Rich markers"
    description="Marker content is not limited to one short label. It can contain a title, description and small metadata rows."
    note="Links inside Marker Content keep the component's underline styles.">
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
    title="Variants"
    description="The component also provides separator and border variants for timelines, lists and grouped annotations."
    note="The separator variant needs text content to balance its side rules.">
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
    'title' => 'x-ui::marker',
    'description' => 'inline separator or status marker for conversations and annotations.',
    'props' => [
      ['variant', 'string', "default", "default, separator (rules on both sides) or border (bottom border)."],
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Marker Icon and Marker Content.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::marker-icon</code> and <code>x-ui::marker-content</code> — simple wrappers; icons are sized to size-4.</li>
      </ul>
      <p class="mt-2">A11y: Marker is presentational. If it separates sections, consider an <code>hr</code> or heading instead. Links inside Marker Content are underlined. The component has no keyboard behavior.</p>
      <p class="mt-2">Limitations: separator variant uses ::before/::after flex rules and needs text content to balance. Marker is inline layout and is not portaled.</p>',
  ])
</div>
