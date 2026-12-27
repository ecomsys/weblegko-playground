<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Dropdown Menu opens a list of actions from a trigger button. It supports groups, labels, shortcuts and destructive items. Users can open it with a click or with the keyboard, move through items with arrow keys and close it with Escape or a click outside.
  </p>

  <x-playground.example
    title="Basic dropdown menu"
    description="Put Dropdown Menu Trigger and Dropdown Menu Content inside Dropdown Menu. Items call hide() when clicked, close the menu and return focus to the trigger. Disabled items are skipped by keyboard navigation."
    note="The content has role=&quot;menu&quot;, data-align, data-side and min-width of 8rem. Add a width class such as <code>w-48</code> to make the menu wider. Destructive items use <code>variant=&quot;destructive&quot;</code>.">
    <x-slot:preview>
      <x-ui::dropdown-menu>
        <x-ui::dropdown-menu-trigger>Open menu</x-ui::dropdown-menu-trigger>
        <x-ui::dropdown-menu-content class="w-48">
          <x-ui::dropdown-menu-label>My Account</x-ui::dropdown-menu-label>
          <x-ui::dropdown-menu-separator />
          <x-ui::dropdown-menu-item>Profile <x-ui::dropdown-menu-shortcut>⌘P</x-ui::dropdown-menu-shortcut></x-ui::dropdown-menu-item>
          <x-ui::dropdown-menu-item>Settings</x-ui::dropdown-menu-item>
          <x-ui::dropdown-menu-item disabled>Disabled item</x-ui::dropdown-menu-item>
          <x-ui::dropdown-menu-separator />
          <x-ui::dropdown-menu-item variant="destructive">Log out</x-ui::dropdown-menu-item>
        </x-ui::dropdown-menu-content>
      </x-ui::dropdown-menu>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::dropdown-menu>
  <x-ui::dropdown-menu-trigger>Open menu</x-ui::dropdown-menu-trigger>
  <x-ui::dropdown-menu-content class="w-48">
    <x-ui::dropdown-menu-label>My Account</x-ui::dropdown-menu-label>
    <x-ui::dropdown-menu-separator />
    <x-ui::dropdown-menu-item>Profile <x-ui::dropdown-menu-shortcut>⌘P</x-ui::dropdown-menu-shortcut></x-ui::dropdown-menu-item>
    <x-ui::dropdown-menu-item>Settings</x-ui::dropdown-menu-item>
    <x-ui::dropdown-menu-item disabled>Disabled item</x-ui::dropdown-menu-item>
    <x-ui::dropdown-menu-separator />
    <x-ui::dropdown-menu-item variant="destructive">Log out</x-ui::dropdown-menu-item>
  </x-ui::dropdown-menu-content>
</x-ui::dropdown-menu>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Groups, icons and inset"
    description="Wrap items in Dropdown Menu Group to keep them together. Use Dropdown Menu Label with the inset prop when items have icons: the label gets the same left padding as the item text. Icons inside items are sized and colored automatically, including the destructive color on destructive items."
    >
    <x-slot:preview>
      <x-ui::dropdown-menu>
        <x-ui::dropdown-menu-trigger>Open grouped menu</x-ui::dropdown-menu-trigger>
        <x-ui::dropdown-menu-content class="w-52">
          <x-ui::dropdown-menu-group>
            <x-ui::dropdown-menu-label inset>My Account</x-ui::dropdown-menu-label>
            <x-ui::dropdown-menu-item><x-ui::icon name="user" /> Profile</x-ui::dropdown-menu-item>
            <x-ui::dropdown-menu-item><x-ui::icon name="mail" /> Messages</x-ui::dropdown-menu-item>
          </x-ui::dropdown-menu-group>
          <x-ui::dropdown-menu-separator />
          <x-ui::dropdown-menu-group>
            <x-ui::dropdown-menu-label inset>Workspace</x-ui::dropdown-menu-label>
            <x-ui::dropdown-menu-item><x-ui::icon name="bell" /> Notifications</x-ui::dropdown-menu-item>
            <x-ui::dropdown-menu-item disabled><x-ui::icon name="box" /> Archived</x-ui::dropdown-menu-item>
          </x-ui::dropdown-menu-group>
        </x-ui::dropdown-menu-content>
      </x-ui::dropdown-menu>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::dropdown-menu>
  <x-ui::dropdown-menu-trigger>Open grouped menu</x-ui::dropdown-menu-trigger>
  <x-ui::dropdown-menu-content class="w-52">
    <x-ui::dropdown-menu-group>
      <x-ui::dropdown-menu-label inset>My Account</x-ui::dropdown-menu-label>
      <x-ui::dropdown-menu-item><x-ui::icon name="user" /> Profile</x-ui::dropdown-menu-item>
      <x-ui::dropdown-menu-item><x-ui::icon name="mail" /> Messages</x-ui::dropdown-menu-item>
    </x-ui::dropdown-menu-group>
    <x-ui::dropdown-menu-separator />
    <x-ui::dropdown-menu-group>
      <x-ui::dropdown-menu-label inset>Workspace</x-ui::dropdown-menu-label>
      <x-ui::dropdown-menu-item><x-ui::icon name="bell" /> Notifications</x-ui::dropdown-menu-item>
      <x-ui::dropdown-menu-item disabled><x-ui::icon name="box" /> Archived</x-ui::dropdown-menu-item>
    </x-ui::dropdown-menu-group>
  </x-ui::dropdown-menu-content>
</x-ui::dropdown-menu>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Alignment and side"
    description="Set align to start (default) or end on Dropdown Menu Content to align the menu with the left or right edge of the trigger. Set side to top (default bottom) to open the menu above the trigger. Give the preview container enough space above the trigger so the menu is not clipped."
    >
    <x-slot:preview>
      <div class="grid gap-3">
        <div class="flex justify-end">
          <x-ui::dropdown-menu>
            <x-ui::dropdown-menu-trigger>Align end</x-ui::dropdown-menu-trigger>
            <x-ui::dropdown-menu-content align="end" class="w-48">
              <x-ui::dropdown-menu-item>Profile</x-ui::dropdown-menu-item>
              <x-ui::dropdown-menu-item>Billing</x-ui::dropdown-menu-item>
              <x-ui::dropdown-menu-item>Settings</x-ui::dropdown-menu-item>
            </x-ui::dropdown-menu-content>
          </x-ui::dropdown-menu>
        </div>
        <div class="pt-36">
          <x-ui::dropdown-menu>
            <x-ui::dropdown-menu-trigger>Open above</x-ui::dropdown-menu-trigger>
            <x-ui::dropdown-menu-content side="top" class="w-48">
              <x-ui::dropdown-menu-item>Profile</x-ui::dropdown-menu-item>
              <x-ui::dropdown-menu-item>Billing</x-ui::dropdown-menu-item>
              <x-ui::dropdown-menu-item>Settings</x-ui::dropdown-menu-item>
            </x-ui::dropdown-menu-content>
          </x-ui::dropdown-menu>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-3">
  <div class="flex justify-end">
    <x-ui::dropdown-menu>
      <x-ui::dropdown-menu-trigger>Align end</x-ui::dropdown-menu-trigger>
      <x-ui::dropdown-menu-content align="end" class="w-48">
        <x-ui::dropdown-menu-item>Profile</x-ui::dropdown-menu-item>
        <x-ui::dropdown-menu-item>Billing</x-ui::dropdown-menu-item>
        <x-ui::dropdown-menu-item>Settings</x-ui::dropdown-menu-item>
      </x-ui::dropdown-menu-content>
    </x-ui::dropdown-menu>
  </div>
  <div class="pt-36">
    <x-ui::dropdown-menu>
      <x-ui::dropdown-menu-trigger>Open above</x-ui::dropdown-menu-trigger>
      <x-ui::dropdown-menu-content side="top" class="w-48">
        <x-ui::dropdown-menu-item>Profile</x-ui::dropdown-menu-item>
        <x-ui::dropdown-menu-item>Billing</x-ui::dropdown-menu-item>
        <x-ui::dropdown-menu-item>Settings</x-ui::dropdown-menu-item>
      </x-ui::dropdown-menu-content>
    </x-ui::dropdown-menu>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::dropdown-menu',
    'description' => 'renders a menu of actions that opens from a trigger button.',
    'props' => [
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Dropdown Menu Trigger and Dropdown Menu Content.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::dropdown-menu-trigger</code> — button that opens the menu; prop <code>disabled</code>; gets <code>aria-haspopup=&quot;menu&quot;</code>, <code>aria-expanded</code> and <code>data-state</code>.</li>
        <li><code>x-ui::dropdown-menu-content</code> — the menu panel; props <code>align</code> (<code>start</code> default, <code>end</code>) and <code>side</code> (<code>bottom</code> default, <code>top</code>). Has <code>role=&quot;menu&quot;</code>, <code>data-align</code> and <code>data-side</code>.</li>
        <li><code>x-ui::dropdown-menu-group</code> — <code>role=&quot;group&quot;</code> wrapper for related items.</li>
        <li><code>x-ui::dropdown-menu-label</code> — section heading; prop <code>inset</code> adds left padding to align with item text after an icon.</li>
        <li><code>x-ui::dropdown-menu-item</code> — action button; props <code>variant</code> (<code>default</code>, <code>destructive</code>), <code>inset</code> and <code>disabled</code>. Has <code>role=&quot;menuitem&quot;</code> and <code>data-variant</code>.</li>
        <li><code>x-ui::dropdown-menu-separator</code> — <code>role=&quot;separator&quot;</code> line between groups.</li>
        <li><code>x-ui::dropdown-menu-shortcut</code> — right-aligned shortcut hint inside an item.</li>
      </ul>
      <p class="mt-2">Behavior: the trigger opens the menu on click, ArrowDown or ArrowUp; keyboard opening moves focus to the first item. Inside the menu, ArrowDown and ArrowUp cycle through enabled items, Home and End jump to the first and last item, Escape closes the menu and returns focus to the trigger, Tab closes it, and a click outside closes it. Clicking an enabled item closes the menu and returns focus to the trigger. Disabled items are skipped. The content is not teleported: it is absolutely positioned inside a <code>relative inline-block</code> root, so a parent with <code>overflow: hidden</code> can clip it. Each menu keeps its own state.</p>',
  ])
</div>
