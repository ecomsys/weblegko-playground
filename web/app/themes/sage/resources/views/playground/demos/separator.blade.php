<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Separator draws a thin divider between groups of content. Use it to split sections of a page, list rows or controls in a toolbar. It has a horizontal and a vertical orientation and is purely visual: it does not add margin, so control spacing with a parent flex or grid gap.
  </p>

  <x-playground.example
    title="Horizontal separator"
    description="The default horizontal separator takes the full width of its container and is one pixel high. Place it between blocks, or add vertical margin with spacing utilities on its class."
    note="The separator exposes role=&quot;separator&quot; and aria-orientation, so assistive technology can announce the division between sections.">
    <x-slot:preview>
      <div class="w-full max-w-md space-y-4 rounded-xl border border-border p-4">
        <div class="text-sm font-medium">Profile</div>
        <p class="text-sm text-muted-foreground">Manage your public name, photo and bio.</p>
        <x-ui::separator />
        <div class="text-sm font-medium">Preferences</div>
        <p class="text-sm text-muted-foreground">Choose language, timezone and theme.</p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="w-full max-w-md space-y-4 rounded-xl border border-border p-4">
  <div class="text-sm font-medium">Profile</div>
  <p class="text-sm text-muted-foreground">Manage your public name, photo and bio.</p>
  <x-ui::separator />
  <div class="text-sm font-medium">Preferences</div>
  <p class="text-sm text-muted-foreground">Choose language, timezone and theme.</p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Vertical separator"
    description="Set orientation=&quot;vertical&quot; to divide controls in a horizontal row. The separator stretches to the height of the flex row (align-items: stretch); give the row a fixed height or vertical padding if the content is short."
    note="Vertical separators are zero-width-looking dividers — width: 1px and self-stretch. Use them between links in a footer or actions in a toolbar.">
    <x-slot:preview>
      <div class="flex h-8 items-center gap-3 text-sm">
        <span>Left</span>
        <x-ui::separator orientation="vertical" />
        <span>Middle</span>
        <x-ui::separator orientation="vertical" />
        <span>Right</span>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex h-8 items-center gap-3 text-sm">
  <span>Left</span>
  <x-ui::separator orientation="vertical" />
  <span>Middle</span>
  <x-ui::separator orientation="vertical" />
  <span>Right</span>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="In a menu or toolbar"
    description="Use Separator between groups of items inside a card or toolbar. It accepts classes, so you can adjust colour or spacing with utilities like my-2 or bg-border/60."
    note="Separator has no decorative-only switch and no label slot. For a divider with a centred label, build it from flex items with your own lines.">
    <x-slot:preview>
      <div class="flex w-full max-w-sm flex-wrap items-center gap-2 rounded-lg border border-border p-2 text-sm">
        <x-ui::button variant="ghost" size="sm">Cut</x-ui::button>
        <x-ui::button variant="ghost" size="sm">Copy</x-ui::button>
        <x-ui::separator orientation="vertical" class="mx-1 h-4 my-auto" />
        <x-ui::button variant="ghost" size="sm">Paste</x-ui::button>
        <x-ui::separator orientation="vertical" class="mx-1 h-4 my-auto" />
        <x-ui::button variant="ghost" size="sm" class="text-destructive">Delete</x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex w-full max-w-sm flex-wrap items-center gap-2 rounded-lg border border-border p-2 text-sm">
  <x-ui::button variant="ghost" size="sm">Cut</x-ui::button>
  <x-ui::button variant="ghost" size="sm">Copy</x-ui::button>
  <x-ui::separator orientation="vertical" class="mx-1 h-4 my-auto" />
  <x-ui::button variant="ghost" size="sm">Paste</x-ui::button>
  <x-ui::separator orientation="vertical" class="mx-1 h-4 my-auto" />
  <x-ui::button variant="ghost" size="sm" class="text-destructive">Delete</x-ui::button>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::separator',
    'description' => 'visual divider between groups of content.',
    'props' => [
      ['orientation', 'string', "horizontal", "horizontal or vertical. Any other value renders horizontal styling while the attribute value is written as given."],
      ['class', 'string', '—', 'Merged with the root classes; use for colour, height or margins.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [],
    'notes' => '<p>The separator is a plain <code>div</code> with <code>role=&quot;separator&quot;</code>, <code>aria-orientation</code>, <code>data-slot=&quot;separator&quot;</code> and <code>data-orientation</code>. It has no children and no events. It uses <code>bg-border</code>; override with a background utility on <code>class</code> if needed.</p>
      <p class="mt-2">Horizontal separator: <code>h-px w-full</code>. Vertical separator: <code>w-px self-stretch</code>, so it is visible only inside a flex/grid row with a height (set <code>h-*</code> on it when the row height is driven by text). Separator does not add spacing; put <code>space-y-*</code>, <code>gap-*</code> or margins on the parent or the separator.</p>
      <p class="mt-2">Limitations: no <code>decorative</code>/<code>aria-hidden</code> prop and no label slot. For a labelled divider, compose your own flex row. It is not interactive and never takes focus.</p>',
  ])
</div>
