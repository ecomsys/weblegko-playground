<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Menubar is a horizontal bar of menus, like the menu bar of a desktop app. Each menu opens below its trigger and supports items, shortcuts, checkboxes, radio groups and submenus. Users can click between menus or move with the keyboard.
  </p>

  <x-playground.example
    title="Application menubar"
    description="Put several Menubar Menu blocks inside Menubar. Each menu contains a trigger and content. While a menu is open, moving the pointer to another menu switches it, and ArrowLeft or ArrowRight moves between triggers. Submenus open to the right of their trigger on hover or with ArrowRight. Checkbox and radio items keep their own state."
    note="Triggers have <code>role=&quot;menuitem&quot;</code>, <code>aria-haspopup=&quot;menu&quot;</code> and <code>aria-expanded</code>; menus have <code>role=&quot;menu&quot;</code>. Choosing an item dispatches <code>ui-menubar-select</code> with the item value; this preview shows the last selected value.">
    <x-slot:preview>
      <div class="grid gap-4" x-data="{ last: '—' }" x-on:ui-menubar-select="last = $event.detail.value + ($event.detail.checked !== undefined ? ' (' + ($event.detail.checked ? 'checked' : 'unchecked') + ')' : '')">
        <x-ui::menubar>
          <x-ui::menubar-menu>
            <x-ui::menubar-trigger>File</x-ui::menubar-trigger>
            <x-ui::menubar-content class="w-48">
              <x-ui::menubar-label>File</x-ui::menubar-label>
              <x-ui::menubar-item value="new-tab">New Tab <x-ui::menubar-shortcut>⌘T</x-ui::menubar-shortcut></x-ui::menubar-item>
              <x-ui::menubar-item value="new-window">New Window <x-ui::menubar-shortcut>⌘N</x-ui::menubar-shortcut></x-ui::menubar-item>
              <x-ui::menubar-separator />
              <x-ui::menubar-sub>
                <x-ui::menubar-sub-trigger>Share</x-ui::menubar-sub-trigger>
                <x-ui::menubar-sub-content>
                  <x-ui::menubar-item value="email-link">Email link</x-ui::menubar-item>
                  <x-ui::menubar-item value="messages">Messages</x-ui::menubar-item>
                  <x-ui::menubar-separator />
                  <x-ui::menubar-item value="delete-share" variant="destructive">Delete</x-ui::menubar-item>
                </x-ui::menubar-sub-content>
              </x-ui::menubar-sub>
              <x-ui::menubar-separator />
              <x-ui::menubar-item value="close" variant="destructive">Close</x-ui::menubar-item>
            </x-ui::menubar-content>
          </x-ui::menubar-menu>
          <x-ui::menubar-menu>
            <x-ui::menubar-trigger>View</x-ui::menubar-trigger>
            <x-ui::menubar-content class="w-52">
              <x-ui::menubar-checkbox-item :checked="true">Show Bookmarks</x-ui::menubar-checkbox-item>
              <x-ui::menubar-checkbox-item>Show Full URLs</x-ui::menubar-checkbox-item>
              <x-ui::menubar-separator />
              <x-ui::menubar-radio-group value="pedro">
                <x-ui::menubar-label :inset="true">People</x-ui::menubar-label>
                <x-ui::menubar-radio-item value="pedro">Pedro Duarte</x-ui::menubar-radio-item>
                <x-ui::menubar-radio-item value="colm">Colm Tuite</x-ui::menubar-radio-item>
              </x-ui::menubar-radio-group>
              <x-ui::menubar-separator />
              <x-ui::menubar-item disabled inset>Disabled item</x-ui::menubar-item>
            </x-ui::menubar-content>
          </x-ui::menubar-menu>
        </x-ui::menubar>
        <p class="text-sm text-muted-foreground">Last selected: <span class="font-medium text-foreground" x-text="last">—</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-4" x-data="{ last: '—' }" x-on:ui-menubar-select="last = $event.detail.value + ($event.detail.checked !== undefined ? ' (' + ($event.detail.checked ? 'checked' : 'unchecked') + ')' : '')">
  <x-ui::menubar>
    <x-ui::menubar-menu>
      <x-ui::menubar-trigger>File</x-ui::menubar-trigger>
      <x-ui::menubar-content class="w-48">
        <x-ui::menubar-label>File</x-ui::menubar-label>
        <x-ui::menubar-item value="new-tab">New Tab <x-ui::menubar-shortcut>⌘T</x-ui::menubar-shortcut></x-ui::menubar-item>
        <x-ui::menubar-item value="new-window">New Window <x-ui::menubar-shortcut>⌘N</x-ui::menubar-shortcut></x-ui::menubar-item>
        <x-ui::menubar-separator />
        <x-ui::menubar-sub>
          <x-ui::menubar-sub-trigger>Share</x-ui::menubar-sub-trigger>
          <x-ui::menubar-sub-content>
            <x-ui::menubar-item value="email-link">Email link</x-ui::menubar-item>
            <x-ui::menubar-item value="messages">Messages</x-ui::menubar-item>
            <x-ui::menubar-separator />
            <x-ui::menubar-item value="delete-share" variant="destructive">Delete</x-ui::menubar-item>
          </x-ui::menubar-sub-content>
        </x-ui::menubar-sub>
        <x-ui::menubar-separator />
        <x-ui::menubar-item value="close" variant="destructive">Close</x-ui::menubar-item>
      </x-ui::menubar-content>
    </x-ui::menubar-menu>
    <x-ui::menubar-menu>
      <x-ui::menubar-trigger>View</x-ui::menubar-trigger>
      <x-ui::menubar-content class="w-52">
        <x-ui::menubar-checkbox-item :checked="true">Show Bookmarks</x-ui::menubar-checkbox-item>
        <x-ui::menubar-checkbox-item>Show Full URLs</x-ui::menubar-checkbox-item>
        <x-ui::menubar-separator />
        <x-ui::menubar-radio-group value="pedro">
          <x-ui::menubar-label :inset="true">People</x-ui::menubar-label>
          <x-ui::menubar-radio-item value="pedro">Pedro Duarte</x-ui::menubar-radio-item>
          <x-ui::menubar-radio-item value="colm">Colm Tuite</x-ui::menubar-radio-item>
        </x-ui::menubar-radio-group>
        <x-ui::menubar-separator />
        <x-ui::menubar-item disabled inset>Disabled item</x-ui::menubar-item>
      </x-ui::menubar-content>
    </x-ui::menubar-menu>
  </x-ui::menubar>
  <p class="text-sm text-muted-foreground">Last selected: <span class="font-medium text-foreground" x-text="last">—</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Submenus and pointer transitions"
    description="Two submenus sit next to each other in the File menu. A submenu opens after a short hover delay, stays open while the pointer crosses the gap to its panel or moves diagonally, and closes after a short delay when the pointer moves to another item or submenu. Only one submenu is open at a time."
    note="The gap between the menu and the submenu is bridged by an invisible strip, and the close delay covers diagonal movement. Clicking a submenu trigger toggles it on touch devices; hovering opens it on desktop. Escape, Arrow Left or a click outside closes the submenu or menu.">
    <x-slot:preview>
      <div class="grid gap-4" x-data="{ last: '—' }" x-on:ui-menubar-select="last = $event.detail.value">
        <x-ui::menubar>
          <x-ui::menubar-menu>
            <x-ui::menubar-trigger>File</x-ui::menubar-trigger>
            <x-ui::menubar-content class="w-44">
              <x-ui::menubar-item value="new-tab">New Tab <x-ui::menubar-shortcut>⌘T</x-ui::menubar-shortcut></x-ui::menubar-item>
              <x-ui::menubar-separator />
              <x-ui::menubar-sub>
                <x-ui::menubar-sub-trigger>Share</x-ui::menubar-sub-trigger>
                <x-ui::menubar-sub-content class="w-36">
                  <x-ui::menubar-item value="share-email">Email link</x-ui::menubar-item>
                  <x-ui::menubar-item value="share-message">Message</x-ui::menubar-item>
                  <x-ui::menubar-item value="share-chat">Chat</x-ui::menubar-item>
                </x-ui::menubar-sub-content>
              </x-ui::menubar-sub>
              <x-ui::menubar-sub>
                <x-ui::menubar-sub-trigger>Export</x-ui::menubar-sub-trigger>
                <x-ui::menubar-sub-content class="w-36">
                  <x-ui::menubar-item value="export-pdf">PDF</x-ui::menubar-item>
                  <x-ui::menubar-item value="export-html">HTML</x-ui::menubar-item>
                  <x-ui::menubar-item value="export-zip">ZIP archive</x-ui::menubar-item>
                </x-ui::menubar-sub-content>
              </x-ui::menubar-sub>
              <x-ui::menubar-separator />
              <x-ui::menubar-item value="close" variant="destructive">Close</x-ui::menubar-item>
            </x-ui::menubar-content>
          </x-ui::menubar-menu>
          <x-ui::menubar-menu>
            <x-ui::menubar-trigger>View</x-ui::menubar-trigger>
            <x-ui::menubar-content class="w-44">
              <x-ui::menubar-item value="reload">Reload</x-ui::menubar-item>
              <x-ui::menubar-item value="zoom-in">Zoom In</x-ui::menubar-item>
              <x-ui::menubar-item value="zoom-out">Zoom Out</x-ui::menubar-item>
            </x-ui::menubar-content>
          </x-ui::menubar-menu>
        </x-ui::menubar>
        <p class="text-sm text-muted-foreground">Last selected: <span class="font-medium text-foreground" x-text="last">—</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-4" x-data="{ last: '—' }" x-on:ui-menubar-select="last = $event.detail.value">
  <x-ui::menubar>
    <x-ui::menubar-menu>
      <x-ui::menubar-trigger>File</x-ui::menubar-trigger>
      <x-ui::menubar-content class="w-44">
        <x-ui::menubar-item value="new-tab">New Tab <x-ui::menubar-shortcut>⌘T</x-ui::menubar-shortcut></x-ui::menubar-item>
        <x-ui::menubar-separator />
        <x-ui::menubar-sub>
          <x-ui::menubar-sub-trigger>Share</x-ui::menubar-sub-trigger>
          <x-ui::menubar-sub-content class="w-36">
            <x-ui::menubar-item value="share-email">Email link</x-ui::menubar-item>
            <x-ui::menubar-item value="share-message">Message</x-ui::menubar-item>
            <x-ui::menubar-item value="share-chat">Chat</x-ui::menubar-item>
          </x-ui::menubar-sub-content>
        </x-ui::menubar-sub>
        <x-ui::menubar-sub>
          <x-ui::menubar-sub-trigger>Export</x-ui::menubar-sub-trigger>
          <x-ui::menubar-sub-content class="w-36">
            <x-ui::menubar-item value="export-pdf">PDF</x-ui::menubar-item>
            <x-ui::menubar-item value="export-html">HTML</x-ui::menubar-item>
            <x-ui::menubar-item value="export-zip">ZIP archive</x-ui::menubar-item>
          </x-ui::menubar-sub-content>
        </x-ui::menubar-sub>
        <x-ui::menubar-separator />
        <x-ui::menubar-item value="close" variant="destructive">Close</x-ui::menubar-item>
      </x-ui::menubar-content>
    </x-ui::menubar-menu>
    <x-ui::menubar-menu>
      <x-ui::menubar-trigger>View</x-ui::menubar-trigger>
      <x-ui::menubar-content class="w-44">
        <x-ui::menubar-item value="reload">Reload</x-ui::menubar-item>
        <x-ui::menubar-item value="zoom-in">Zoom In</x-ui::menubar-item>
        <x-ui::menubar-item value="zoom-out">Zoom Out</x-ui::menubar-item>
      </x-ui::menubar-content>
    </x-ui::menubar-menu>
  </x-ui::menubar>
  <p class="text-sm text-muted-foreground">Last selected: <span class="font-medium text-foreground" x-text="last">—</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Align end"
    description="Add w-full and justify-between to Menubar to spread menus across the bar. Set align to end on Menubar Content so a menu that sits on the right edge opens to the left and stays inside the viewport. Disabled items are dimmed and skipped by the keyboard."
    >
    <x-slot:preview>
      <x-ui::menubar class="w-full justify-between">
        <x-ui::menubar-menu>
          <x-ui::menubar-trigger>File</x-ui::menubar-trigger>
          <x-ui::menubar-content class="w-48">
            <x-ui::menubar-item>New Tab <x-ui::menubar-shortcut>⌘T</x-ui::menubar-shortcut></x-ui::menubar-item>
            <x-ui::menubar-item>New Window <x-ui::menubar-shortcut>⌘N</x-ui::menubar-shortcut></x-ui::menubar-item>
          </x-ui::menubar-content>
        </x-ui::menubar-menu>
        <x-ui::menubar-menu>
          <x-ui::menubar-trigger>Edit</x-ui::menubar-trigger>
          <x-ui::menubar-content align="end" class="w-44">
            <x-ui::menubar-item>Undo <x-ui::menubar-shortcut>⌘Z</x-ui::menubar-shortcut></x-ui::menubar-item>
            <x-ui::menubar-item disabled>Redo</x-ui::menubar-item>
          </x-ui::menubar-content>
        </x-ui::menubar-menu>
      </x-ui::menubar>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::menubar class="w-full justify-between">
  <x-ui::menubar-menu>
    <x-ui::menubar-trigger>File</x-ui::menubar-trigger>
    <x-ui::menubar-content class="w-48">
      <x-ui::menubar-item>New Tab <x-ui::menubar-shortcut>⌘T</x-ui::menubar-shortcut></x-ui::menubar-item>
      <x-ui::menubar-item>New Window <x-ui::menubar-shortcut>⌘N</x-ui::menubar-shortcut></x-ui::menubar-item>
    </x-ui::menubar-content>
  </x-ui::menubar-menu>
  <x-ui::menubar-menu>
    <x-ui::menubar-trigger>Edit</x-ui::menubar-trigger>
    <x-ui::menubar-content align="end" class="w-44">
      <x-ui::menubar-item>Undo <x-ui::menubar-shortcut>⌘Z</x-ui::menubar-shortcut></x-ui::menubar-item>
      <x-ui::menubar-item disabled>Redo</x-ui::menubar-item>
    </x-ui::menubar-content>
  </x-ui::menubar-menu>
</x-ui::menubar>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::menubar',
    'description' => 'renders a horizontal bar of menus with keyboard, hover and submenu support.',
    'props' => [
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [
      ['ui-menubar-select', '{ value: string, checked?: boolean }', 'Dispatched when an item, checkbox item or radio item is selected.'],
    ],
    'slots' => [
      ['default', 'Menubar Menu blocks.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::menubar-menu</code> — wrapper for one trigger and its content.</li>
        <li><code>x-ui::menubar-trigger</code> — button that opens its menu; has <code>role=&quot;menuitem&quot;</code>, <code>aria-haspopup=&quot;menu&quot;</code>, <code>aria-expanded</code> and <code>data-state</code>.</li>
        <li><code>x-ui::menubar-content</code> — menu panel below the trigger; prop <code>align</code> (<code>start</code> default, <code>end</code>). Has <code>role=&quot;menu&quot;</code> and <code>min-width</code> of 10rem. Add a width class such as <code>w-48</code>.</li>
        <li><code>x-ui::menubar-item</code> — menu item; props <code>variant</code> (<code>default</code>, <code>destructive</code>), <code>disabled</code>, <code>inset</code> and <code>value</code>. Has <code>role=&quot;menuitem&quot;</code>, <code>data-value</code> and <code>data-variant</code>. If <code>value</code> is omitted, the trimmed slot text is used; set <code>value</code> when the slot contains a shortcut or an icon.</li>
        <li><code>x-ui::menubar-checkbox-item</code> — toggling item with a check marker; props <code>checked</code>, <code>disabled</code>, <code>inset</code>, <code>value</code>. Has <code>role=&quot;menuitemcheckbox&quot;</code> and <code>aria-checked</code>; dispatches <code>ui-menubar-select</code> with <code>value</code> and <code>checked</code>.</li>
        <li><code>x-ui::menubar-radio-group</code> — <code>role=&quot;group&quot;</code> wrapper with prop <code>value</code> for the selected radio item.</li>
        <li><code>x-ui::menubar-radio-item</code> — radio item; props <code>value</code> (required), <code>disabled</code>, <code>inset</code>. Has <code>role=&quot;menuitemradio&quot;</code> and <code>aria-checked</code>; dispatches <code>ui-menubar-select</code> with <code>value</code>.</li>
        <li><code>x-ui::menubar-label</code>, <code>x-ui::menubar-separator</code>, <code>x-ui::menubar-shortcut</code> — heading (prop <code>inset</code>), separator and right-aligned shortcut hint.</li>
        <li><code>x-ui::menubar-sub</code>, <code>x-ui::menubar-sub-trigger</code> (props <code>inset</code>, <code>disabled</code>), <code>x-ui::menubar-sub-content</code> — submenu that opens to the right of its trigger. A short hover delay opens it, a short close delay keeps it reachable by diagonal pointer movement, and an invisible bridge covers the gap to the panel.</li>
      </ul>
      <p class="mt-2">Behavior: a trigger opens its menu on click, ArrowDown, Enter or Space (ArrowUp opens it and focuses the last item). While a menu is open, moving the pointer to another menu switches it. On a focused trigger, ArrowLeft and ArrowRight move between triggers and switch the open menu; Home and End jump to the first and last trigger; Escape closes the menu. Inside a menu, ArrowDown and ArrowUp cycle through enabled items, Home and End jump to the first and last item, Enter or Space activates the focused item, Escape closes the menu and returns focus to its trigger, Tab closes it, and a click outside closes it. Choosing an item closes the menu and returns focus to the trigger. Disabled items are skipped. Submenus open on hover (90 ms delay), click, ArrowRight, Enter or Space and focus their first item; the hover bridge and a 240 ms close delay prevent premature closing when the pointer crosses the gap or moves diagonally. Only one submenu stays open per menu, and moving to another item or switching menus closes the previous submenu. On touch devices a tap opens the submenu and a second tap closes it. ArrowLeft or Escape in a submenu closes it and returns focus to its trigger. Hovering an item moves focus to it in the open menu. Menus and submenus are not teleported and can be clipped by a parent with <code>overflow: hidden</code>; the submenu opens to the right, so leave space on that side.</p>',
  ])
</div>
