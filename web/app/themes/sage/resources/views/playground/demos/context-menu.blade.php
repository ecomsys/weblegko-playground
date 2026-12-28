@php
$c = app(\App\Content\ContentRepository::class)->demo('context-menu')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-context-menu"
  :title="$c['examples']['basic-context-menu']['title']"
  :description="$c['examples']['basic-context-menu']['description'] ?? null"
  :note="$c['examples']['basic-context-menu']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::context-menu>
        <x-ui::context-menu-trigger class="flex h-36 w-full items-center justify-center rounded-lg border border-dashed border-border text-sm text-muted-foreground focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 focus-visible:outline-none">Right click here</x-ui::context-menu-trigger>
        <x-ui::context-menu-content>
          <x-ui::context-menu-item>Back</x-ui::context-menu-item>
          <x-ui::context-menu-item>Reload</x-ui::context-menu-item>
          <x-ui::context-menu-separator />
          <x-ui::context-menu-item>Inspect</x-ui::context-menu-item>
        </x-ui::context-menu-content>
      </x-ui::context-menu>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::context-menu>
  <x-ui::context-menu-trigger class="flex h-36 w-full items-center justify-center rounded-lg border border-dashed border-border text-sm text-muted-foreground focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 focus-visible:outline-none">Right click here</x-ui::context-menu-trigger>
  <x-ui::context-menu-content>
    <x-ui::context-menu-item>Back</x-ui::context-menu-item>
    <x-ui::context-menu-item>Reload</x-ui::context-menu-item>
    <x-ui::context-menu-separator />
    <x-ui::context-menu-item>Inspect</x-ui::context-menu-item>
  </x-ui::context-menu-content>
</x-ui::context-menu>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="labels-shortcuts-and-variants"
  :title="$c['examples']['labels-shortcuts-and-variants']['title']"
  :description="$c['examples']['labels-shortcuts-and-variants']['description'] ?? null"
  :note="$c['examples']['labels-shortcuts-and-variants']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::context-menu>
        <x-ui::context-menu-trigger class="flex h-36 w-full items-center justify-center rounded-lg border border-dashed border-border text-sm text-muted-foreground focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 focus-visible:outline-none">Right click for file actions</x-ui::context-menu-trigger>
        <x-ui::context-menu-content class="w-52">
          <x-ui::context-menu-label>File</x-ui::context-menu-label>
          <x-ui::context-menu-item>Open <x-ui::context-menu-shortcut>⌘O</x-ui::context-menu-shortcut></x-ui::context-menu-item>
          <x-ui::context-menu-item>Rename <x-ui::context-menu-shortcut>F2</x-ui::context-menu-shortcut></x-ui::context-menu-item>
          <x-ui::context-menu-item disabled>Duplicate</x-ui::context-menu-item>
          <x-ui::context-menu-separator />
          <x-ui::context-menu-item variant="destructive"><x-ui::icon name="trash" /> Delete</x-ui::context-menu-item>
        </x-ui::context-menu-content>
      </x-ui::context-menu>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::context-menu>
  <x-ui::context-menu-trigger class="flex h-36 w-full items-center justify-center rounded-lg border border-dashed border-border text-sm text-muted-foreground focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 focus-visible:outline-none">Right click for file actions</x-ui::context-menu-trigger>
  <x-ui::context-menu-content class="w-52">
    <x-ui::context-menu-label>File</x-ui::context-menu-label>
    <x-ui::context-menu-item>Open <x-ui::context-menu-shortcut>⌘O</x-ui::context-menu-shortcut></x-ui::context-menu-item>
    <x-ui::context-menu-item>Rename <x-ui::context-menu-shortcut>F2</x-ui::context-menu-shortcut></x-ui::context-menu-item>
    <x-ui::context-menu-item disabled>Duplicate</x-ui::context-menu-item>
    <x-ui::context-menu-separator />
    <x-ui::context-menu-item variant="destructive"><x-ui::icon name="trash" /> Delete</x-ui::context-menu-item>
  </x-ui::context-menu-content>
</x-ui::context-menu>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'context-menu',
  'title' => 'x-ui::context-menu',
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
