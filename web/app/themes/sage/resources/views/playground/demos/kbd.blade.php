<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Kbd shows keyboard input and shortcuts. It renders a native <code>&lt;kbd&gt;</code> element, does not receive pointer events and is not selectable. Kbd Group joins several keys with a small gap.
  </p>

  <x-playground.example
    title="Basic key hints"
    description="Place Kbd next to a text label or inside a sentence. Each key gets its own element so screen readers and users can read the combination."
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
    title="Kbd Group"
    description="Wrap a key combination in Kbd Group to keep the keys together as one unit. Use it right-aligned in menu rows and search hints."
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
    title="Shortcut hint in a search field"
    description="Show the keyboard shortcut at the right side of an input. This is the most common use of Kbd: hints for power users in search and command bars."
    note="The hint is decorative for mouse users. The input still has a normal <code>aria-label</code>; do not hide the input label behind Kbd only.">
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
    title="Inside Tooltip"
    description="Kbd inside Tooltip Content automatically switches to a translucent background and the tooltip text color. Hover or focus the button to see it."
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
    title="Custom size and colors"
    description="Kbd accepts any classes. Change height, padding and colors for special cases, for example a highlighted key or a larger hint on a landing page."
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
    'title' => 'x-ui::kbd',
    'description' => 'renders a native kbd element with compact key styles.',
    'props' => [
      ['class', 'string', '—', 'Merged with the base classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the kbd element (for example aria-label).'],
      ['children', 'slot', '—', 'Key text or an icon.'],
    ],
    'slots' => [
      ['default', 'Key name, symbol or content.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponent: x-ui::kbd-group</p>
      <p class="mt-1">Renders a <code>&lt;kbd data-slot=&quot;kbd-group&quot;&gt;</code> wrapper with <code>inline-flex items-center gap-1</code>. Put several <code>x-ui::kbd</code> elements inside. Both components have no JavaScript, no props and no events. Inside <code>Tooltip Content</code> (<code>data-slot=&quot;tooltip-content&quot;</code>) Kbd switches to a translucent background automatically.</p>',
  ])
</div>
