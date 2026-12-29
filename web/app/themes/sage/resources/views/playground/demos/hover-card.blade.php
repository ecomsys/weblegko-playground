@php
$c = app(\App\Content\ContentRepository::class)->demo('hover-card')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-hover-card"
  :title="$c['examples']['basic-hover-card']['title']"
  :description="$c['examples']['basic-hover-card']['description'] ?? null"
  :note="$c['examples']['basic-hover-card']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::hover-card>
        <x-ui::hover-card-trigger href="#example" class="text-sm font-medium underline underline-offset-4">@weblegko</x-ui::hover-card-trigger>
        <x-ui::hover-card-content align="start" class="grid gap-2">
          <div class="flex gap-3">
            <x-ui::avatar>
              <x-ui::avatar-fallback>WL</x-ui::avatar-fallback>
            </x-ui::avatar>
            <div>
              <div class="font-medium">Weblegko UI</div>
              <div class="text-xs text-muted-foreground">@weblegko</div>
            </div>
          </div>
          <p class="text-sm">Blade components for WordPress, Sage and Acorn. Built on shadcn/ui design tokens.</p>
          <div class="flex items-center justify-between gap-2">
            <span class="text-xs text-muted-foreground">Joined January 2026</span>
            <a href="#example" class="text-xs font-medium text-foreground underline underline-offset-4">View profile</a>
          </div>
        </x-ui::hover-card-content>
      </x-ui::hover-card>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::hover-card>
  <x-ui::hover-card-trigger href="#example" class="text-sm font-medium underline underline-offset-4">@weblegko</x-ui::hover-card-trigger>
  <x-ui::hover-card-content align="start" class="grid gap-2">
    <div class="flex gap-3">
      <x-ui::avatar>
        <x-ui::avatar-fallback>WL</x-ui::avatar-fallback>
      </x-ui::avatar>
      <div>
        <div class="font-medium">Weblegko UI</div>
        <div class="text-xs text-muted-foreground">@weblegko</div>
      </div>
    </div>
    <p class="text-sm">Blade components for WordPress, Sage and Acorn. Built on shadcn/ui design tokens.</p>
    <div class="flex items-center justify-between gap-2">
      <span class="text-xs text-muted-foreground">Joined January 2026</span>
      <a href="#example" class="text-xs font-medium text-foreground underline underline-offset-4">View profile</a>
    </div>
  </x-ui::hover-card-content>
</x-ui::hover-card>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="alignment"
  :title="$c['examples']['alignment']['title']"
  :description="$c['examples']['alignment']['description'] ?? null"
  :note="$c['examples']['alignment']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid gap-3">
        <div class="flex justify-start">
          <x-ui::hover-card>
            <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Align start</x-ui::hover-card-trigger>
            <x-ui::hover-card-content align="start">
              <div class="text-sm font-medium">Aligned to start</div>
              <p class="mt-1 text-xs text-muted-foreground">The card is aligned to the left edge of the trigger.</p>
            </x-ui::hover-card-content>
          </x-ui::hover-card>
        </div>
        <div class="flex justify-center">
          <x-ui::hover-card>
            <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Align center</x-ui::hover-card-trigger>
            <x-ui::hover-card-content>
              <div class="text-sm font-medium">Aligned to center</div>
              <p class="mt-1 text-xs text-muted-foreground">This is the default: the card is centered on the trigger.</p>
            </x-ui::hover-card-content>
          </x-ui::hover-card>
        </div>
        <div class="flex justify-end">
          <x-ui::hover-card>
            <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Align end</x-ui::hover-card-trigger>
            <x-ui::hover-card-content align="end">
              <div class="text-sm font-medium">Aligned to end</div>
              <p class="mt-1 text-xs text-muted-foreground">The card is aligned to the right edge of the trigger.</p>
            </x-ui::hover-card-content>
          </x-ui::hover-card>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-3">
  <div class="flex justify-start">
    <x-ui::hover-card>
      <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Align start</x-ui::hover-card-trigger>
      <x-ui::hover-card-content align="start">
        <div class="text-sm font-medium">Aligned to start</div>
        <p class="mt-1 text-xs text-muted-foreground">The card is aligned to the left edge of the trigger.</p>
      </x-ui::hover-card-content>
    </x-ui::hover-card>
  </div>
  <div class="flex justify-center">
    <x-ui::hover-card>
      <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Align center</x-ui::hover-card-trigger>
      <x-ui::hover-card-content>
        <div class="text-sm font-medium">Aligned to center</div>
        <p class="mt-1 text-xs text-muted-foreground">This is the default: the card is centered on the trigger.</p>
      </x-ui::hover-card-content>
    </x-ui::hover-card>
  </div>
  <div class="flex justify-end">
    <x-ui::hover-card>
      <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Align end</x-ui::hover-card-trigger>
      <x-ui::hover-card-content align="end">
        <div class="text-sm font-medium">Aligned to end</div>
        <p class="mt-1 text-xs text-muted-foreground">The card is aligned to the right edge of the trigger.</p>
      </x-ui::hover-card-content>
    </x-ui::hover-card>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="opens-above-the-trigger"
  :title="$c['examples']['opens-above-the-trigger']['title']"
  :description="$c['examples']['opens-above-the-trigger']['description'] ?? null"
  :note="$c['examples']['opens-above-the-trigger']['note'] ?? null"
>
    <x-slot:preview>
      <div class="pt-28">
        <x-ui::hover-card>
          <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Open above</x-ui::hover-card-trigger>
          <x-ui::hover-card-content side="top" align="start">
            <div class="text-sm font-medium">Opens above</div>
            <p class="mt-1 text-xs text-muted-foreground">This card is placed above the trigger with the side prop.</p>
          </x-ui::hover-card-content>
        </x-ui::hover-card>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="pt-28">
  <x-ui::hover-card>
    <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Open above</x-ui::hover-card-trigger>
    <x-ui::hover-card-content side="top" align="start">
      <div class="text-sm font-medium">Opens above</div>
      <p class="mt-1 text-xs text-muted-foreground">This card is placed above the trigger with the side prop.</p>
    </x-ui::hover-card-content>
  </x-ui::hover-card>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="open-and-close-delays"
  :title="$c['examples']['open-and-close-delays']['title']"
  :description="$c['examples']['open-and-close-delays']['description'] ?? null"
  :note="$c['examples']['open-and-close-delays']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid gap-3">
        <x-ui::hover-card>
          <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Default delays: 700 / 300 ms</x-ui::hover-card-trigger>
          <x-ui::hover-card-content align="start">
            <div class="text-sm font-medium">Default delays</div>
            <p class="mt-1 text-xs text-muted-foreground">Opens after 700 ms and closes 300 ms after the pointer leaves.</p>
          </x-ui::hover-card-content>
        </x-ui::hover-card>
        <x-ui::hover-card :open-delay="100" :close-delay="100">
          <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Fast delays: 100 / 100 ms</x-ui::hover-card-trigger>
          <x-ui::hover-card-content align="start">
            <div class="text-sm font-medium">Fast delays</div>
            <p class="mt-1 text-xs text-muted-foreground">Opens after 100 ms and closes 100 ms after the pointer leaves.</p>
          </x-ui::hover-card-content>
        </x-ui::hover-card>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-3">
  <x-ui::hover-card>
    <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Default delays: 700 / 300 ms</x-ui::hover-card-trigger>
    <x-ui::hover-card-content align="start">
      <div class="text-sm font-medium">Default delays</div>
      <p class="mt-1 text-xs text-muted-foreground">Opens after 700 ms and closes 300 ms after the pointer leaves.</p>
    </x-ui::hover-card-content>
  </x-ui::hover-card>
  <x-ui::hover-card :open-delay="100" :close-delay="100">
    <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Fast delays: 100 / 100 ms</x-ui::hover-card-trigger>
    <x-ui::hover-card-content align="start">
      <div class="text-sm font-medium">Fast delays</div>
      <p class="mt-1 text-xs text-muted-foreground">Opens after 100 ms and closes 100 ms after the pointer leaves.</p>
    </x-ui::hover-card-content>
  </x-ui::hover-card>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'hover-card',
  'title' => 'x-ui::hover-card',
  'props' => [
    ['class', 'string', '—'],
    ['open', 'bool', 'false'],
    ['openDelay', 'int', '700'],
    ['closeDelay', 'int', '300'],
  ],
  'events' => [
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
