@php
$c = app(\App\Content\ContentRepository::class)->demo('navigation-menu')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-navigation-menu"
  :title="$c['examples']['basic-navigation-menu']['title']"
  :description="$c['examples']['basic-navigation-menu']['description'] ?? null"
  :note="$c['examples']['basic-navigation-menu']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::navigation-menu>
        <x-ui::navigation-menu-list>
          <x-ui::navigation-menu-item>
            <x-ui::navigation-menu-trigger>Getting started</x-ui::navigation-menu-trigger>
            <x-ui::navigation-menu-content>
              <div class="grid w-72 gap-1 p-2">
                <x-ui::navigation-menu-link href="#!">Introduction</x-ui::navigation-menu-link>
                <x-ui::navigation-menu-link href="#!">Installation</x-ui::navigation-menu-link>
                <x-ui::navigation-menu-link href="#!">Usage</x-ui::navigation-menu-link>
              </div>
            </x-ui::navigation-menu-content>
          </x-ui::navigation-menu-item>

          <x-ui::navigation-menu-item>
            <x-ui::navigation-menu-trigger>Components</x-ui::navigation-menu-trigger>
            <x-ui::navigation-menu-content>
              <div class="grid w-64 gap-1 p-2">
                <x-ui::navigation-menu-link href="#!" :active="true">Buttons</x-ui::navigation-menu-link>
                <x-ui::navigation-menu-link href="#!">Dialogs</x-ui::navigation-menu-link>
                <x-ui::navigation-menu-link href="#!">Sidebar</x-ui::navigation-menu-link>
              </div>
            </x-ui::navigation-menu-content>
          </x-ui::navigation-menu-item>

          <x-ui::navigation-menu-item>
            <x-ui::navigation-menu-link href="#!" class="px-3 py-2">Docs</x-ui::navigation-menu-link>
          </x-ui::navigation-menu-item>
        </x-ui::navigation-menu-list>
      </x-ui::navigation-menu>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::navigation-menu>
  <x-ui::navigation-menu-list>
    <x-ui::navigation-menu-item>
      <x-ui::navigation-menu-trigger>Getting started</x-ui::navigation-menu-trigger>
      <x-ui::navigation-menu-content>
        <div class="grid w-72 gap-1 p-2">
          <x-ui::navigation-menu-link href="#!">Introduction</x-ui::navigation-menu-link>
          <x-ui::navigation-menu-link href="#!">Installation</x-ui::navigation-menu-link>
          <x-ui::navigation-menu-link href="#!">Usage</x-ui::navigation-menu-link>
        </div>
      </x-ui::navigation-menu-content>
    </x-ui::navigation-menu-item>

    <x-ui::navigation-menu-item>
      <x-ui::navigation-menu-trigger>Components</x-ui::navigation-menu-trigger>
      <x-ui::navigation-menu-content>
        <div class="grid w-64 gap-1 p-2">
          <x-ui::navigation-menu-link href="#!" :active="true">Buttons</x-ui::navigation-menu-link>
          <x-ui::navigation-menu-link href="#!">Dialogs</x-ui::navigation-menu-link>
          <x-ui::navigation-menu-link href="#!">Sidebar</x-ui::navigation-menu-link>
        </div>
      </x-ui::navigation-menu-content>
    </x-ui::navigation-menu-item>

    <x-ui::navigation-menu-item>
      <x-ui::navigation-menu-link href="#!" class="px-3 py-2">Docs</x-ui::navigation-menu-link>
    </x-ui::navigation-menu-item>
  </x-ui::navigation-menu-list>
</x-ui::navigation-menu>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="grouped-links-and-pointer-transitions"
  :title="$c['examples']['grouped-links-and-pointer-transitions']['title']"
  :description="$c['examples']['grouped-links-and-pointer-transitions']['description'] ?? null"
  :note="$c['examples']['grouped-links-and-pointer-transitions']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::navigation-menu>
        <x-ui::navigation-menu-list>
          <x-ui::navigation-menu-item>
            <x-ui::navigation-menu-trigger>Product</x-ui::navigation-menu-trigger>
            <x-ui::navigation-menu-content>
              <div class="grid w-72 grid-cols-2 gap-1 p-2">
                <x-ui::navigation-menu-link href="#!">Overview</x-ui::navigation-menu-link>
                <x-ui::navigation-menu-link href="#!">Features</x-ui::navigation-menu-link>
                <x-ui::navigation-menu-link href="#!">Pricing</x-ui::navigation-menu-link>
                <x-ui::navigation-menu-link href="#!" :active="true">Changelog</x-ui::navigation-menu-link>
              </div>
            </x-ui::navigation-menu-content>
          </x-ui::navigation-menu-item>

          <x-ui::navigation-menu-item>
            <x-ui::navigation-menu-trigger>Resources</x-ui::navigation-menu-trigger>
            <x-ui::navigation-menu-content>
              <div class="grid w-64 gap-1 p-2">
                <x-ui::navigation-menu-link href="#!">Documentation</x-ui::navigation-menu-link>
                <x-ui::navigation-menu-link href="#!">Guides</x-ui::navigation-menu-link>
                <x-ui::navigation-menu-link href="#!">Support</x-ui::navigation-menu-link>
              </div>
            </x-ui::navigation-menu-content>
          </x-ui::navigation-menu-item>
        </x-ui::navigation-menu-list>
      </x-ui::navigation-menu>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::navigation-menu>
  <x-ui::navigation-menu-list>
    <x-ui::navigation-menu-item>
      <x-ui::navigation-menu-trigger>Product</x-ui::navigation-menu-trigger>
      <x-ui::navigation-menu-content>
        <div class="grid w-72 grid-cols-2 gap-1 p-2">
          <x-ui::navigation-menu-link href="#!">Overview</x-ui::navigation-menu-link>
          <x-ui::navigation-menu-link href="#!">Features</x-ui::navigation-menu-link>
          <x-ui::navigation-menu-link href="#!">Pricing</x-ui::navigation-menu-link>
          <x-ui::navigation-menu-link href="#!" :active="true">Changelog</x-ui::navigation-menu-link>
        </div>
      </x-ui::navigation-menu-content>
    </x-ui::navigation-menu-item>

    <x-ui::navigation-menu-item>
      <x-ui::navigation-menu-trigger>Resources</x-ui::navigation-menu-trigger>
      <x-ui::navigation-menu-content>
        <div class="grid w-64 gap-1 p-2">
          <x-ui::navigation-menu-link href="#!">Documentation</x-ui::navigation-menu-link>
          <x-ui::navigation-menu-link href="#!">Guides</x-ui::navigation-menu-link>
          <x-ui::navigation-menu-link href="#!">Support</x-ui::navigation-menu-link>
        </div>
      </x-ui::navigation-menu-content>
    </x-ui::navigation-menu-item>
  </x-ui::navigation-menu-list>
</x-ui::navigation-menu>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'navigation-menu',
  'title' => 'x-ui::navigation-menu',
  'props' => [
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
