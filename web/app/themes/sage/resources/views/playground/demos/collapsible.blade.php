@php
$c = app(\App\Content\ContentRepository::class)->demo('collapsible')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-collapsible"
  :title="$c['examples']['basic-collapsible']['title']"
  :description="$c['examples']['basic-collapsible']['description'] ?? null"
  :note="$c['examples']['basic-collapsible']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::collapsible class="w-full max-w-sm space-y-2">
        <div class="flex items-center justify-between gap-4">
          <span class="text-sm font-semibold">Order #4189</span>
          <x-ui::collapsible-trigger class="inline-flex h-7 items-center justify-center rounded-lg px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Toggle</x-ui::collapsible-trigger>
        </div>
        <div class="text-sm">Status: Shipped</div>
        <x-ui::collapsible-content class="text-sm text-muted-foreground">Items: 3 · Total: $42.00</x-ui::collapsible-content>
      </x-ui::collapsible>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::collapsible class="w-full max-w-sm space-y-2">
  <div class="flex items-center justify-between gap-4">
    <span class="text-sm font-semibold">Order #4189</span>
    <x-ui::collapsible-trigger class="inline-flex h-7 items-center justify-center rounded-lg px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Toggle</x-ui::collapsible-trigger>
  </div>
  <div class="text-sm">Status: Shipped</div>
  <x-ui::collapsible-content class="text-sm text-muted-foreground">Items: 3 · Total: $42.00</x-ui::collapsible-content>
</x-ui::collapsible>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="open-by-default"
  :title="$c['examples']['open-by-default']['title']"
  :description="$c['examples']['open-by-default']['description'] ?? null"
  :note="$c['examples']['open-by-default']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::collapsible :open="true" class="w-full max-w-sm rounded-xl border border-border p-4">
        <div class="flex items-center justify-between gap-4">
          <span class="text-sm font-medium">Delivery details</span>
          <x-ui::collapsible-trigger class="inline-flex h-7 items-center justify-center rounded-lg border border-border px-2.5 text-xs font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Show details</x-ui::collapsible-trigger>
        </div>
        <x-ui::collapsible-content class="pt-3 text-sm text-muted-foreground">
          <p>Standard delivery takes 3-5 business days. Tracking is available after dispatch.</p>
        </x-ui::collapsible-content>
      </x-ui::collapsible>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::collapsible :open="true" class="w-full max-w-sm rounded-xl border border-border p-4">
  <div class="flex items-center justify-between gap-4">
    <span class="text-sm font-medium">Delivery details</span>
    <x-ui::collapsible-trigger class="inline-flex h-7 items-center justify-center rounded-lg border border-border px-2.5 text-xs font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Show details</x-ui::collapsible-trigger>
  </div>
  <x-ui::collapsible-content class="pt-3 text-sm text-muted-foreground">
    <p>Standard delivery takes 3-5 business days. Tracking is available after dispatch.</p>
  </x-ui::collapsible-content>
</x-ui::collapsible>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="disabled-trigger-and-composed-content"
  :title="$c['examples']['disabled-trigger-and-composed-content']['title']"
  :description="$c['examples']['disabled-trigger-and-composed-content']['description'] ?? null"
  :note="$c['examples']['disabled-trigger-and-composed-content']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid w-full max-w-sm gap-4">
        <x-ui::collapsible class="rounded-xl border border-border p-4">
          <div class="flex items-center justify-between gap-4">
            <span class="text-sm font-medium">Filters</span>
            <x-ui::collapsible-trigger class="inline-flex h-7 items-center gap-1.5 rounded-lg px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">
              <x-ui::icon name="search" class="size-4" />
              <span>More filters</span>
            </x-ui::collapsible-trigger>
          </div>
          <x-ui::collapsible-content class="pt-3">
            <ul class="space-y-2 text-sm text-muted-foreground">
              <li class="flex items-center justify-between gap-2"><span>In stock</span><x-ui::badge variant="secondary">24</x-ui::badge></li>
              <li class="flex items-center justify-between gap-2"><span>On sale</span><x-ui::badge variant="secondary">8</x-ui::badge></li>
            </ul>
          </x-ui::collapsible-content>
        </x-ui::collapsible>
        <x-ui::collapsible class="rounded-xl border border-border p-4">
          <div class="flex items-center justify-between gap-4">
            <span class="text-sm font-medium">Archived orders</span>
            <x-ui::collapsible-trigger disabled class="inline-flex h-7 items-center justify-center rounded-lg px-2.5 text-sm font-medium disabled:pointer-events-none disabled:opacity-50">Unavailable</x-ui::collapsible-trigger>
          </div>
          <x-ui::collapsible-content class="pt-3 text-sm text-muted-foreground">Archive access is disabled for this account.</x-ui::collapsible-content>
        </x-ui::collapsible>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid w-full max-w-sm gap-4">
  <x-ui::collapsible class="rounded-xl border border-border p-4">
    <div class="flex items-center justify-between gap-4">
      <span class="text-sm font-medium">Filters</span>
      <x-ui::collapsible-trigger class="inline-flex h-7 items-center gap-1.5 rounded-lg px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">
        <x-ui::icon name="search" class="size-4" />
        <span>More filters</span>
      </x-ui::collapsible-trigger>
    </div>
    <x-ui::collapsible-content class="pt-3">
      <ul class="space-y-2 text-sm text-muted-foreground">
        <li class="flex items-center justify-between gap-2"><span>In stock</span><x-ui::badge variant="secondary">24</x-ui::badge></li>
        <li class="flex items-center justify-between gap-2"><span>On sale</span><x-ui::badge variant="secondary">8</x-ui::badge></li>
      </ul>
    </x-ui::collapsible-content>
  </x-ui::collapsible>
  <x-ui::collapsible class="rounded-xl border border-border p-4">
    <div class="flex items-center justify-between gap-4">
      <span class="text-sm font-medium">Archived orders</span>
      <x-ui::collapsible-trigger disabled class="inline-flex h-7 items-center justify-center rounded-lg px-2.5 text-sm font-medium disabled:pointer-events-none disabled:opacity-50">Unavailable</x-ui::collapsible-trigger>
    </div>
    <x-ui::collapsible-content class="pt-3 text-sm text-muted-foreground">Archive access is disabled for this account.</x-ui::collapsible-content>
  </x-ui::collapsible>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'collapsible',
  'title' => 'x-ui::collapsible',
  'props' => [
    ['open', 'bool', 'false'],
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
