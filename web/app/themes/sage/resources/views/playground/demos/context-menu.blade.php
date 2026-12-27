<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Context Menu opens at the pointer on a right click. It replaces the browser context menu inside its trigger area. The menu uses the same items, labels, shortcuts and keyboard behavior as Dropdown Menu.
  </p>

  <x-playground.example
    title="Basic context menu"
    description="Put Context Menu Trigger and Context Menu Content inside Context Menu. Right click inside the dashed area to open the menu at the pointer. The position is clamped to stay inside the viewport. Click an item, press Escape or click outside to close it."
    note="The trigger is a plain container with <code>tabindex=&quot;-1&quot;</code> and <code>data-slot=&quot;context-menu-trigger&quot;</code>. Pass size and border classes to make the right-click area visible. The content has <code>role=&quot;menu&quot;</code> and is fixed at the pointer coordinates.">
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
    title="Labels, shortcuts and variants"
    description="Add a Context Menu Label, shortcut hints and destructive styling to build a full menu. Shortcuts are right-aligned and change color when their item is focused. Add a width class such as w-52 to set the menu width."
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
    'title' => 'x-ui::context-menu',
    'description' => 'renders a menu that opens at the pointer on a right click.',
    'props' => [
      ['class', 'string', '—', 'Merged with the root classes (the root uses display: contents).'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Context Menu Trigger and Context Menu Content.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::context-menu-trigger</code> — area that opens the menu on the <code>contextmenu</code> event; wraps any content. It is a <code>div</code> with <code>tabindex=&quot;-1&quot;</code> and <code>select-none</code>; add size, border and alignment classes to define the clickable area.</li>
        <li><code>x-ui::context-menu-content</code> — fixed panel positioned at the pointer; clamped to stay at least 8 px inside the viewport. Has <code>role=&quot;menu&quot;</code>, <code>min-width</code> of 9rem and <code>max-height</code> of 24rem. Add a width class such as <code>w-52</code>.</li>
        <li><code>x-ui::context-menu-item</code> — action button; props <code>variant</code> (<code>default</code>, <code>destructive</code>), <code>inset</code> and <code>disabled</code>. Has <code>role=&quot;menuitem&quot;</code> and <code>data-variant</code>.</li>
        <li><code>x-ui::context-menu-label</code> — section heading; prop <code>inset</code> adds left padding to align with item text after an icon.</li>
        <li><code>x-ui::context-menu-separator</code> — <code>role=&quot;separator&quot;</code> line between groups.</li>
        <li><code>x-ui::context-menu-shortcut</code> — right-aligned shortcut hint inside an item; its color follows the focused item.</li>
      </ul>
      <p class="mt-2">Behavior: a right click inside the trigger prevents the browser menu and opens the menu at the pointer; focus moves to the first enabled item. ArrowDown and ArrowUp cycle through enabled items, Home and End jump to the first and last item, Escape closes the menu and returns focus to the trigger, Tab closes it, and a click outside closes it. Clicking an enabled item closes the menu and returns focus to the trigger. Disabled items are skipped. There is no Context Menu Group subcomponent: use labels and separators to organize items. Each menu keeps its own state.</p>',
  ])
</div>
