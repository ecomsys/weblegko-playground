<?php

return [
    'prose' => [
        'p1' => 'Combobox combines a text input with a filterable listbox. The user can type to filter, pick an item with the mouse or keyboard, and clear the value. The selected value goes to a hidden input for forms.',
    ],
    'examples' => [
        'basic-combobox' => [
            'title' => 'Basic combobox',
            'description' => 'Put Combobox Input and Combobox Content inside Combobox. Typing filters the items; Arrow Up/Down move the active item, Enter selects it and Escape closes the list. A disabled item stays visible but cannot be chosen.',
            'note' => 'The input has <code>role=&quot;combobox&quot;</code>, <code>aria-expanded</code> and <code>aria-autocomplete=&quot;list&quot;</code>; items have <code>role=&quot;option&quot;</code> and <code>aria-selected</code>. The empty message shows when no item matches the query.',
        ],
        'initial-value-clear-button-and-trigger' => [
            'title' => 'Initial value, clear button and trigger',
            'description' => 'Set value to show an initial item. Combobox Input has showClear to add a clear button and showTrigger (on by default) to add the chevron button. When a value is selected, the clear button replaces the chevron; clearing shows the list again.',
        ],
        'groups-labels-and-separators' => [
            'title' => 'Groups, labels and separators',
            'description' => 'Wrap items in Combobox Group with a Combobox Label. Groups hide automatically when none of their items match the query. Use Combobox Separator between groups.',
        ],
        'disabled-combobox' => [
            'title' => 'Disabled combobox',
            'description' => 'Set disabled on Combobox to block typing, opening and clearing. The input and buttons show the disabled state and the list stays closed.',
        ],
        'reaction-on-change-and-programmatic-change' => [
            'title' => 'Reaction on change and programmatic change',
            'description' => 'Listen to ui-combobox-change to read value and label. The buttons call setValue on the Combobox root; setValue updates the input, the check marks and the hidden input without opening the list.',
            'note' => 'To change the value from code, find the Combobox root and call <code>Alpine.$data(root).setValue(\'blueberry\')</code>, or dispatch a <code>ui-combobox-set</code> event with <code>detail.value</code> on the root.',
        ],
        'form-submission' => [
            'title' => 'Form submission',
            'description' => 'When name is set, Combobox renders a hidden input with the selected value. The form below shows what FormData contains after each change.',
        ],
    ],
    'api' => [
        'x-ui::combobox' => [
            'description' => 'renders a filterable combobox with an input, a listbox popup and a hidden form input.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the component\'s internal classes via Tailwind Merge.',
                'name' => 'Form field name for the hidden input.',
                'value' => 'Initial selected value. The label is taken from the matching item.',
                'placeholder' => 'Input placeholder.',
                'disabled' => 'Disables typing, opening and clearing.',
            ],
            'events' => [
                'ui-combobox-change' => 'Dispatched when the user selects or clears an item. Bubbles.',
            ],
            'slots' => [
                'default' => 'Combobox Input and Combobox Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::combobox-input</code> — input with wrapper; props <code>showTrigger</code> (default true) and <code>showClear</code> (default false). The wrapper takes focus-visible ring classes.</li>
        <li><code>x-ui::combobox-content</code> — popup panel, shown when open.</li>
        <li><code>x-ui::combobox-list</code> — scrollable listbox (<code>role=&quot;listbox&quot;</code>).</li>
        <li><code>x-ui::combobox-item</code> — option; props <code>value</code> (required), <code>disabled</code>. Shows a check icon when selected.</li>
        <li><code>x-ui::combobox-group</code>, <code>x-ui::combobox-label</code>, <code>x-ui::combobox-separator</code> — grouping; groups hide when no item matches.</li>
        <li><code>x-ui::combobox-empty</code> — empty message, shown when no item is visible; default text &quot;No items found.&quot;.</li>
      </ul>
      <p class="mt-2">Keyboard: type to filter, Arrow Up/Down to move, Home/End, Enter to select, Escape to close, Tab to close. Programmatic change: <code>Alpine.$data(root).setValue(value)</code> or the <code>ui-combobox-set</code> event with <code>detail.value</code>. The list shows all items again when the input text matches the selected label.</p>',
        ],
    ],
];
