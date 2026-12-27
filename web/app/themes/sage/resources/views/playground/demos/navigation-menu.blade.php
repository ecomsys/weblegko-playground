<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Navigation Menu is a horizontal set of links where some items open a panel below the trigger. On desktop a panel opens on hover and switches when the pointer moves to another trigger; on all devices a click toggles it. A bridge covers the gap to the panel and leaving the whole menu closes it after a short delay, so moving the pointer to the panel does not close it accidentally.
  </p>

  <x-playground.example
    title="Basic navigation menu"
    description="Put Navigation Menu List and Navigation Menu Item blocks inside Navigation Menu. Each item holds either a trigger with a content panel or a plain link. Hover a trigger to open its panel, move the pointer to another trigger to switch, or click a trigger to toggle it. Clicking a link or pressing Escape closes the panel."
    note="The trigger has <code>aria-haspopup=&quot;menu&quot;</code>, <code>aria-expanded</code> and <code>data-state</code>; the panel has <code>data-state</code>. The panel is not teleported: it is absolutely positioned below the item, so a parent with <code>overflow: hidden</code> can clip it."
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
    title="Grouped links and pointer transitions"
    description="A panel can hold a grid of links. Move the pointer diagonally from a trigger into its panel, or move it to the next trigger to switch panels. One panel stays open at a time. When the pointer leaves the triggers and panels, the open panel closes after a short delay. With the keyboard, Arrow Left/Right and Home/End move between triggers, Arrow Down opens a panel and focuses its first link, Escape closes it and returns focus to the trigger, and Tab moves out of the menu and closes it."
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
    'title' => 'x-ui::navigation-menu',
    'description' => 'renders a horizontal navigation bar with hover or click panels.',
    'props' => [
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root nav element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Navigation Menu List with Navigation Menu Item elements.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::navigation-menu-list</code> — flex row of items.</li>
        <li><code>x-ui::navigation-menu-item</code> — relative wrapper for a trigger and its panel or a plain link.</li>
        <li><code>x-ui::navigation-menu-trigger</code> — button that opens a panel. Gets <code>aria-haspopup=&quot;menu&quot;</code>, <code>aria-expanded</code> and <code>data-state</code>.</li>
        <li><code>x-ui::navigation-menu-content</code> — floating panel; <code>min-width</code> 18rem. Add a width class such as <code>w-64</code> to the inner grid.</li>
        <li><code>x-ui::navigation-menu-link</code> — link item; props <code>href</code> (default <code>#</code>) and <code>active</code> (adds <code>data-active</code>).</li>
      </ul>
      <p class="mt-2">Behavior: on mouse devices, hovering a trigger opens its panel and moving to another trigger switches it; clicking a trigger toggles it on all devices. The 0.375rem gap between the trigger and the panel is covered by an invisible bridge, and leaving the whole menu closes it after 180 ms; entering another trigger or the panel cancels the close. One panel is open at a time. Keyboard: Arrow Left/Right and Home/End move between triggers, Arrow Down opens a panel and focuses its first link, Enter/Space toggle it, Escape closes it and returns focus to the trigger, and moving focus out of the menu closes it. A click outside also closes it. The panel is not teleported: it is absolutely positioned below the item, so a parent with <code>overflow: hidden</code> can clip it. On narrow screens keep the panel width within the viewport.</p>',
  ])
</div>
