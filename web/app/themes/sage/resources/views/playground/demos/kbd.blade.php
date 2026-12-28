@php
$c = app(\App\Content\ContentRepository::class)->demo('kbd')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-key-hints"
  :title="$c['examples']['basic-key-hints']['title']"
  :description="$c['examples']['basic-key-hints']['description'] ?? null"
  :note="$c['examples']['basic-key-hints']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-x-6 gap-y-3 text-sm">
        <span class="flex items-center gap-1">Press <x-ui::kbd>⌘</x-ui::kbd><x-ui::kbd>K</x-ui::kbd> to search</span>
        <span class="flex items-center gap-1">Save <x-ui::kbd>Ctrl</x-ui::kbd> + <x-ui::kbd>S</x-ui::kbd></span>
        <span class="flex items-center gap-1">Close <x-ui::kbd>Esc</x-ui::kbd></span>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<span class="flex items-center gap-1">Press <x-ui::kbd>⌘</x-ui::kbd><x-ui::kbd>K</x-ui::kbd> to search</span>
<span class="flex items-center gap-1">Save <x-ui::kbd>Ctrl</x-ui::kbd> + <x-ui::kbd>S</x-ui::kbd></span>
<span class="flex items-center gap-1">Close <x-ui::kbd>Esc</x-ui::kbd></span>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="kbd-group"
  :title="$c['examples']['kbd-group']['title']"
  :description="$c['examples']['kbd-group']['description'] ?? null"
  :note="$c['examples']['kbd-group']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-md gap-3">
        <div class="flex items-center justify-between gap-4 rounded-lg border border-border px-3 py-2 text-sm">
          <span>Command palette</span>
          <x-ui::kbd-group>
            <x-ui::kbd>⌘</x-ui::kbd>
            <x-ui::kbd>K</x-ui::kbd>
          </x-ui::kbd-group>
        </div>
        <div class="flex items-center justify-between gap-4 rounded-lg border border-border px-3 py-2 text-sm">
          <span>New file</span>
          <x-ui::kbd-group aria-label="Control Shift P">
            <x-ui::kbd>Ctrl</x-ui::kbd>
            <x-ui::kbd>Shift</x-ui::kbd>
            <x-ui::kbd>P</x-ui::kbd>
          </x-ui::kbd-group>
        </div>
        <div class="flex items-center gap-2 text-sm text-muted-foreground">
          Search
          <x-ui::kbd-group>
            <x-ui::kbd>Ctrl</x-ui::kbd>
            <x-ui::kbd>/</x-ui::kbd>
          </x-ui::kbd-group>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex items-center justify-between gap-4 rounded-lg border border-border px-3 py-2 text-sm">
  <span>Command palette</span>
  <x-ui::kbd-group>
    <x-ui::kbd>⌘</x-ui::kbd>
    <x-ui::kbd>K</x-ui::kbd>
  </x-ui::kbd-group>
</div>

<div class="flex items-center justify-between gap-4 rounded-lg border border-border px-3 py-2 text-sm">
  <span>New file</span>
  <x-ui::kbd-group aria-label="Control Shift P">
    <x-ui::kbd>Ctrl</x-ui::kbd>
    <x-ui::kbd>Shift</x-ui::kbd>
    <x-ui::kbd>P</x-ui::kbd>
  </x-ui::kbd-group>
</div>

<div class="flex items-center gap-2 text-sm text-muted-foreground">
  Search
  <x-ui::kbd-group>
    <x-ui::kbd>Ctrl</x-ui::kbd>
    <x-ui::kbd>/</x-ui::kbd>
  </x-ui::kbd-group>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="shortcut-hint-in-a-search-field"
  :title="$c['examples']['shortcut-hint-in-a-search-field']['title']"
  :description="$c['examples']['shortcut-hint-in-a-search-field']['description'] ?? null"
  :note="$c['examples']['shortcut-hint-in-a-search-field']['note'] ?? null"
>
    <x-slot:preview>
      <div class="relative max-w-sm">
        <x-ui::input placeholder="Search components..." aria-label="Search components" class="pr-14" />
        <span class="pointer-events-none absolute top-1/2 right-2 -translate-y-1/2">
          <x-ui::kbd>⌘</x-ui::kbd><x-ui::kbd>K</x-ui::kbd>
        </span>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="relative max-w-sm">
  <x-ui::input placeholder="Search components..." aria-label="Search components" class="pr-14" />
  <span class="pointer-events-none absolute top-1/2 right-2 -translate-y-1/2">
    <x-ui::kbd>⌘</x-ui::kbd><x-ui::kbd>K</x-ui::kbd>
  </span>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="inside-tooltip"
  :title="$c['examples']['inside-tooltip']['title']"
  :description="$c['examples']['inside-tooltip']['description'] ?? null"
  :note="$c['examples']['inside-tooltip']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-4">
        <x-ui::tooltip>
          <x-ui::tooltip-trigger>Save</x-ui::tooltip-trigger>
          <x-ui::tooltip-content>
            <span class="flex items-center gap-1">Save <x-ui::kbd>Ctrl</x-ui::kbd><x-ui::kbd>S</x-ui::kbd></span>
          </x-ui::tooltip-content>
        </x-ui::tooltip>
        <p class="text-sm text-muted-foreground">Hover or focus the button.</p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::tooltip>
  <x-ui::tooltip-trigger>Save</x-ui::tooltip-trigger>
  <x-ui::tooltip-content>
    <span class="flex items-center gap-1">Save <x-ui::kbd>Ctrl</x-ui::kbd><x-ui::kbd>S</x-ui::kbd></span>
  </x-ui::tooltip-content>
</x-ui::tooltip>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="custom-size-and-colors"
  :title="$c['examples']['custom-size-and-colors']['title']"
  :description="$c['examples']['custom-size-and-colors']['description'] ?? null"
  :note="$c['examples']['custom-size-and-colors']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-3">
        <x-ui::kbd class="bg-primary text-primary-foreground">Enter</x-ui::kbd>
        <x-ui::kbd class="px-2">Space</x-ui::kbd>
        <x-ui::kbd class="h-6 min-w-6 px-1.5 text-sm">⇧</x-ui::kbd>
        <x-ui::kbd class="border border-border bg-background">⌥</x-ui::kbd>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::kbd class="bg-primary text-primary-foreground">Enter</x-ui::kbd>
<x-ui::kbd class="px-2">Space</x-ui::kbd>
<x-ui::kbd class="h-6 min-w-6 px-1.5 text-sm">⇧</x-ui::kbd>
<x-ui::kbd class="border border-border bg-background">⌥</x-ui::kbd>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'kbd',
  'title' => 'x-ui::kbd',
  'props' => [
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
    ['children', 'slot', '—'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
