@php
$c = app(\App\Content\ContentRepository::class)->demo('badge')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="variants"
  :title="$c['examples']['variants']['title']"
  :description="$c['examples']['variants']['description'] ?? null"
  :note="$c['examples']['variants']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::badge>Default</x-ui::badge>
        <x-ui::badge variant="secondary">Secondary</x-ui::badge>
        <x-ui::badge variant="destructive">Destructive</x-ui::badge>
        <x-ui::badge variant="outline">Outline</x-ui::badge>
        <x-ui::badge variant="ghost">Ghost</x-ui::badge>
        <x-ui::badge variant="link" href="#example">Link</x-ui::badge>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::badge>Default</x-ui::badge>
<x-ui::badge variant="secondary">Secondary</x-ui::badge>
<x-ui::badge variant="destructive">Destructive</x-ui::badge>
<x-ui::badge variant="outline">Outline</x-ui::badge>
<x-ui::badge variant="ghost">Ghost</x-ui::badge>
<x-ui::badge variant="link" href="#example">Link</x-ui::badge>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="with-icons-and-status-dots"
  :title="$c['examples']['with-icons-and-status-dots']['title']"
  :description="$c['examples']['with-icons-and-status-dots']['description'] ?? null"
  :note="$c['examples']['with-icons-and-status-dots']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::badge><x-ui::icon name="check" data-icon="inline-start" /> Verified</x-ui::badge>
        <x-ui::badge variant="secondary"><x-ui::icon name="calendar" data-icon="inline-start" /> Scheduled</x-ui::badge>
        <x-ui::badge variant="outline"><x-ui::icon name="bell" data-icon="inline-end" /> Alerts</x-ui::badge>
        <x-ui::badge variant="secondary" class="gap-1.5"><span class="size-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span> Online</x-ui::badge>
        <x-ui::badge variant="destructive" class="gap-1.5"><span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span> Offline</x-ui::badge>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::badge><x-ui::icon name="check" data-icon="inline-start" /> Verified</x-ui::badge>
<x-ui::badge variant="secondary"><x-ui::icon name="calendar" data-icon="inline-start" /> Scheduled</x-ui::badge>
<x-ui::badge variant="outline"><x-ui::icon name="bell" data-icon="inline-end" /> Alerts</x-ui::badge>
<x-ui::badge variant="secondary" class="gap-1.5"><span class="size-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span> Online</x-ui::badge>
<x-ui::badge variant="destructive" class="gap-1.5"><span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span> Offline</x-ui::badge>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="badges-as-links"
  :title="$c['examples']['badges-as-links']['title']"
  :description="$c['examples']['badges-as-links']['description'] ?? null"
  :note="$c['examples']['badges-as-links']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::badge href="#example" variant="outline">Frontend</x-ui::badge>
        <x-ui::badge href="#example" variant="secondary">Blade</x-ui::badge>
        <x-ui::badge href="https://example.com" target="_blank" rel="noopener noreferrer">External <x-ui::icon name="arrow-right" data-icon="inline-end" /></x-ui::badge>
        <x-ui::badge as="a" href="#example" variant="link">Link badge</x-ui::badge>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::badge href="#example" variant="outline">Frontend</x-ui::badge>
<x-ui::badge href="#example" variant="secondary">Blade</x-ui::badge>
<x-ui::badge href="https://example.com" target="_blank" rel="noopener noreferrer">External <x-ui::icon name="arrow-right" data-icon="inline-end" /></x-ui::badge>
<x-ui::badge as="a" href="#example" variant="link">Link badge</x-ui::badge>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="in-cards-and-headings"
  :title="$c['examples']['in-cards-and-headings']['title']"
  :description="$c['examples']['in-cards-and-headings']['description'] ?? null"
  :note="$c['examples']['in-cards-and-headings']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-md gap-3">
        <x-ui::card>
          <x-ui::card-header>
            <div class="flex items-center gap-2">
              <x-ui::card-title>Release 2.4</x-ui::card-title>
              <x-ui::badge variant="secondary">Beta</x-ui::badge>
            </div>
            <x-ui::card-description>New components and accessibility fixes.</x-ui::card-description>
          </x-ui::card-header>
          <x-ui::card-content>
            <ul class="space-y-2 text-sm">
              <li class="flex items-center justify-between gap-3">
                <span>Sidebar improvements</span>
                <x-ui::badge variant="outline">Done</x-ui::badge>
              </li>
              <li class="flex items-center justify-between gap-3">
                <span>Chart tooltips</span>
                <x-ui::badge variant="destructive">Blocked</x-ui::badge>
              </li>
            </ul>
          </x-ui::card-content>
          <x-ui::card-footer class="flex items-center gap-2">
            <x-ui::button variant="outline">Changelog</x-ui::button>
            <x-ui::button variant="ghost">Comments <x-ui::badge variant="secondary">12</x-ui::badge></x-ui::button>
          </x-ui::card-footer>
        </x-ui::card>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::card>
  <x-ui::card-header>
    <div class="flex items-center gap-2">
      <x-ui::card-title>Release 2.4</x-ui::card-title>
      <x-ui::badge variant="secondary">Beta</x-ui::badge>
    </div>
    <x-ui::card-description>New components and accessibility fixes.</x-ui::card-description>
  </x-ui::card-header>
  <x-ui::card-content>
    <ul class="space-y-2 text-sm">
      <li class="flex items-center justify-between gap-3">
        <span>Sidebar improvements</span>
        <x-ui::badge variant="outline">Done</x-ui::badge>
      </li>
      <li class="flex items-center justify-between gap-3">
        <span>Chart tooltips</span>
        <x-ui::badge variant="destructive">Blocked</x-ui::badge>
      </li>
    </ul>
  </x-ui::card-content>
  <x-ui::card-footer class="flex items-center gap-2">
    <x-ui::button variant="outline">Changelog</x-ui::button>
    <x-ui::button variant="ghost">Comments <x-ui::badge variant="secondary">12</x-ui::badge></x-ui::button>
  </x-ui::card-footer>
</x-ui::card>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="custom-size-and-style"
  :title="$c['examples']['custom-size-and-style']['title']"
  :description="$c['examples']['custom-size-and-style']['description'] ?? null"
  :note="$c['examples']['custom-size-and-style']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::badge class="h-6 px-2.5 text-sm">Larger badge</x-ui::badge>
        <x-ui::badge variant="outline" class="rounded-md">Square corners</x-ui::badge>
        <x-ui::badge class="bg-emerald-600 text-white">Custom color</x-ui::badge>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::badge class="h-6 px-2.5 text-sm">Larger badge</x-ui::badge>
<x-ui::badge variant="outline" class="rounded-md">Square corners</x-ui::badge>
<x-ui::badge class="bg-emerald-600 text-white">Custom color</x-ui::badge>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'badge',
  'title' => 'x-ui::badge',
  'props' => [
    ['class', 'string', '—'],
    ['variant', 'string', 'default'],
    ['href', 'string|null', 'null'],
    ['as', 'string|null', 'null'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
