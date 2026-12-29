<?php

return [
    'prose' => [
        'p1' => 'Select is a custom listbox with a trigger, a menu, groups and keyboard support. It keeps the selected value and label in Alpine, sends <code>ui-select-change</code> and adds a hidden input for forms.',
    ],
    'examples' => [
        'basic-select' => [
            'title' => 'Basic select',
            'description' => 'Put Select Trigger and Select Content inside Select. The trigger shows the placeholder until the user picks an item. Arrow keys, Enter, Space, Home, End, Escape and letter type-ahead work inside the menu.',
        ],
        'groups-labels-and-separators' => [
            'title' => 'Groups, labels and separators',
            'description' => 'Wrap options in Select Group with a Select Label. Use Select Separator between groups or sections. Set disabled on an option to keep it visible but not selectable.',
            'note' => 'The trigger content in this example is the built-in value span that the component renders. With a value and no label prop, the label is taken from the matching option after Alpine starts.',
        ],
        'sizes-and-widths' => [
            'title' => 'Sizes and widths',
            'description' => 'Select Trigger has two sizes: default (h-8) and sm (h-7). Set the width with a Tailwind class on the trigger or on the Select root.',
        ],
        'disabled-invalid-and-field' => [
            'title' => 'Disabled, invalid and Field',
            'description' => 'Set disabled on Select to block the trigger. Wrap the select in Field with invalid to show a label, a description and an error; set aria-invalid=&quot;true&quot; on the trigger to get the destructive border and ring.',
        ],
        'reaction-on-change-and-programmatic-change' => [
            'title' => 'Reaction on change and programmatic change',
            'description' => 'Listen to ui-select-change to update your own state. The buttons set the value with setValue, which updates the trigger and the hidden input without opening the menu.',
            'note' => 'To change the value from code, find the Select root and call <code>Alpine.$data(root).setValue(\'archived\')</code>, or dispatch a <code>ui-select-set</code> event with <code>detail.value</code> on the root.',
        ],
        'long-list' => [
            'title' => 'Long list',
            'description' => 'The menu has a maximum height of 16rem and scrolls when the list is long. Keep long lists grouped so users can scan them faster.',
        ],
        'form-submission' => [
            'title' => 'Form submission',
            'description' => 'When name is set, Select renders a hidden input with the current value. The form below submits the value and shows what FormData contains after each change.',
        ],
    ],
    'api' => [
        'x-ui::select' => [
            'description' => 'renders a custom listbox with a trigger, a menu and a hidden form input.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the component\'s internal classes via Tailwind Merge.',
                'name' => 'Form field name for the hidden input.',
                'value' => 'Initial selected value. The label is taken from the matching option unless label is set.',
                'label' => 'Initial trigger label. Useful for values that are not rendered as visible options.',
                'placeholder' => 'Text shown in the trigger when no value is selected.',
                'disabled' => 'Disables the trigger and blocks opening.',
            ],
            'events' => [
                'ui-select-change' => 'Dispatched when the user selects an option. Bubbles.',
            ],
            'slots' => [
                'default' => 'Select Trigger and Select Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::select-trigger</code> — combobox button; prop <code>size</code> (<code>default</code>, <code>sm</code>). Add width classes here. The trigger renders the value label, a placeholder or the selected option text with a chevron icon.</li>
        <li><code>x-ui::select-content</code> — listbox panel; opens on trigger click, closes on Escape, Tab or click outside.</li>
        <li><code>x-ui::select-item</code> — option; props <code>value</code> (required) and <code>disabled</code>. Shows a check icon when selected.</li>
        <li><code>x-ui::select-group</code>, <code>x-ui::select-label</code>, <code>x-ui::select-separator</code> — grouping.</li>
      </ul>
      <p class="mt-2">Keyboard: Arrow Up/Down, Home, End, Enter/Space, Escape and letter type-ahead. Programmatic change: <code>Alpine.$data(root).setValue(value)</code> or the <code>ui-select-set</code> event with <code>detail.value</code>. The trigger has <code>role=&quot;combobox&quot;</code> and <code>aria-expanded</code>; items have <code>role=&quot;option&quot;</code> and <code>aria-selected</code>. The hidden input makes the value part of FormData.</p>',
        ],
    ],
];
