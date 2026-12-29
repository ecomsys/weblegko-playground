<?php

return [
    'prose' => [
        'p1' => 'Command is a searchable command palette. It filters items as you type and supports groups, separators, shortcuts, keywords and keyboard navigation. It is not a modal: place it inside a Dialog or a Popover when you need an overlay. Use Command Dialog for a full palette scenario.',
    ],
    'examples' => [
        'basic-command-palette' => [
            'title' => 'Basic command palette',
            'description' => 'Put Command Input and Command List inside Command. Type in the input to filter items; every typed word must match an item value or text. ArrowDown and ArrowUp move the active item, Home and End jump to the first and last item, and Enter selects the active item. Focus stays in the input while you navigate.',
            'note' => 'The active item has <code>data-selected=&quot;true&quot;</code> and <code>aria-selected=&quot;true&quot;</code>. Choosing an item marks it with <code>data-checked=&quot;true&quot;</code> and dispatches <code>ui-command-select</code> with the item value. This preview shows the last selected value.',
        ],
        'filter-by-value-and-custom-empty-state' => [
            'title' => 'Filter by value and custom empty state',
            'description' => 'Set value on Command Item to control what the user can search, for example when the label contains a shortcut. Groups with no matching items hide automatically. When no item matches, Command Empty shows its slot content instead of the default text.',
        ],
        'command-palette-dialog' => [
            'title' => 'Command Palette in a Dialog',
            'description' => 'Command Dialog wraps Command in a Dialog and provides a ready palette scenario: open button, backdrop, Escape to close and focus restoration. The example also shows the global Ctrl/Cmd + K shortcut that opens the palette from the keyboard.',
            'note' => 'The shortcut is handled on the page and clicks the open button. Command does not close itself after selection; call <code>hide()</code> in a <code>ui-command-select</code> handler when needed.',
        ],
        'command-with-keywords' => [
            'title' => 'Search keywords',
            'description' => 'Add keywords to a Command Item so it can be found by synonyms and extra words. Search checks the value, text and keywords.',
        ],
        'command-loading-state' => [
            'title' => 'Loading state',
            'description' => 'Command Loading shows an indicator while commands are loaded asynchronously. Place it inside Command List instead of, or together with, items.',
        ],
        'command-in-popover' => [
            'title' => 'Command in a Popover',
            'description' => 'Place Command inside a Popover for a compact inline palette. The autofocus attribute moves focus into the input when it opens.',
        ],
    ],
    'api' => [
        'x-ui::command' => [
            'description' => 'renders a searchable command palette with groups and keyboard navigation.',
            'props' => [
                'class' => 'Merged with the root classes.',
                'label' => 'Invisible label for screen readers; defaults to Command menu.',
                'any attributes' => 'Passed to the root element.',
            ],
            'events' => [
                'ui-command-select' => 'Dispatched when an item is selected by click or Enter.',
            ],
            'slots' => [
                'default' => 'Command Input, Command List and the groups, items, separators and loading state inside it.',
            ],
            'notes' => '<p class=\"font-medium text-foreground\">Subcomponents</p>
      <ul class=\"mt-2 list-disc list-inside space-y-1\">
        <li><code>x-ui::command-input</code> — search field with a search icon; props <code>placeholder</code> (default <code>Type a command or search...</code>) and <code>disabled</code>. Other HTML attributes go to the inner input, including <code>autofocus</code>.</li>
        <li><code>x-ui::command-list</code> — scrollable list; <code>max-height</code> is 18rem. It has the listbox role and is linked to the active item.</li>
        <li><code>x-ui::command-empty</code> — message shown when no item matches; uses <code>No results found.</code> when the slot is empty.</li>
        <li><code>x-ui::command-loading</code> — loading state with an indicator and text.</li>
        <li><code>x-ui::command-group</code> — <code>role=&quot;group&quot;</code> wrapper with an optional <code>heading</code> (also used as the group label). A group hides when no item in it matches.</li>
        <li><code>x-ui::command-item</code> — selectable row with <code>role=&quot;option&quot;</code>; props <code>value</code>, <code>disabled</code> and <code>keywords</code>. If <code>value</code> is omitted, the trimmed slot text is used; set <code>value</code> when the slot contains a shortcut. The selected item gets <code>data-checked=&quot;true&quot;</code> and a check icon; the active item gets <code>data-selected=&quot;true&quot;</code> and <code>aria-selected=&quot;true&quot;</code>.</li>
        <li><code>x-ui::command-separator</code> — <code>role=&quot;separator&quot;</code> line between groups.</li>
        <li><code>x-ui::command-shortcut</code> — right-aligned shortcut hint inside an item.</li>
        <li><code>x-ui::command-dialog</code> — Dialog wrapper for the Command Palette scenario; props <code>open</code>, <code>title</code>, <code>description</code> and <code>showCloseButton</code>. The <code>trigger</code> slot defines the open button.</li>
      </ul>
      <p class=\"mt-2\">Behavior: typing filters items case-insensitively; every word in the query must match the item <code>value</code>, text or <code>keywords</code>. Keyboard navigation keeps focus in the input. ArrowDown and ArrowUp cycle through visible enabled items, Home and End jump to the first and last item, Enter selects the active item, Escape clears the query, and moving the pointer over an item makes it active. Disabled items are still shown when they match, but keyboard navigation and clicks skip them. Selecting an item dispatches <code>ui-command-select</code> with <code>value</code> and marks the item as checked; Command does not close or clear itself. Command has an invisible label for screen readers and correct ARIA links between the input, list and active item.</p>',
        ],
    ],
];
