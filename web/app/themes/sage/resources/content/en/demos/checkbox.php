<?php

return [
    'prose' => [
        'p1' => 'Checkbox is a native checkbox with a styled box. It supports checked, unchecked and indeterminate states, disabled state, groups, native form submission and Alpine binding. State changes dispatch <code>ui-checkbox-change</code>.',
    ],
    'examples' => [
        'states' => [
            'title' => 'States',
            'description' => 'Unchecked, checked, indeterminate and disabled (unchecked, checked and indeterminate). The indeterminate state shows a minus icon and is used when only some items in a group are selected. Checked and indeterminate boxes use the primary color in light and dark themes; focus-visible shows the ring.',
            'note' => 'Pass <code>:indeterminate=&quot;true&quot;</code> for the initial mixed state. Clicking an indeterminate checkbox clears the mixed state and checks it.',
        ],
        'checkbox-group-with-select-all' => [
            'title' => 'Checkbox group with select all',
            'description' => 'A live group of notification channels. The first checkbox selects or clears all channels, and shows the indeterminate state while only some channels are selected.',
            'note' => 'The group state lives in one Alpine scope: <code>x-bind:checked</code> drives each checkbox, and <code>x-effect</code> sets the native <code>indeterminate</code> property on the Select all checkbox. No custom JavaScript is needed.',
        ],
        'reaction-on-change' => [
            'title' => 'Reaction on change',
            'description' => 'Listen to ui-checkbox-change to update your own state, enable a button or send a request. The event detail contains checked and indeterminate booleans.',
        ],
        'with-field-label-and-description' => [
            'title' => 'With Field, Label and description',
            'description' => 'Use Field with horizontal orientation for checkboxes that need a title and a longer description. Field Title and Field Description stay aligned with the box.',
        ],
        'form-value-and-custom-class' => [
            'title' => 'Form value and custom class',
            'description' => 'Checkbox submits its value with a normal form when checked. Pass classes to change the box style; the class is applied to the visual box, not the native input.',
        ],
    ],
    'api' => [
        'x-ui::checkbox' => [
            'description' => 'renders a hidden native checkbox with a styled box and an icon indicator.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the component\'s internal classes via Tailwind Merge.',
                'id' => 'Id of the native input; connect a label with for.',
                'name' => 'Form field name.',
                'value' => 'Value submitted when the checkbox is checked.',
                'checked' => 'Initial checked state.',
                'indeterminate' => 'Initial mixed state. Shows a minus icon.',
                'disabled' => 'Disables the checkbox.',
            ],
            'events' => [
                'ui-checkbox-change' => 'Dispatched on user change. Bubbles.',
            ],
            'notes' => 'Other attributes are passed to the native input (<code>required</code>, <code>aria-label</code>, <code>x-model</code>, <code>x-on:change</code>, <code>x-bind:checked</code>, <code>x-effect</code>), except <code>class</code>, which is applied to the visual box. Native <code>change</code> events bubble. <code>data-state</code> on the visual box is <code>checked</code>, <code>unchecked</code> or <code>indeterminate</code>. Use <code>x-effect=&quot;$el.indeterminate = ...&quot;</code> to control the mixed state from a group. The visual box is 1rem; there are no size variants.',
        ],
    ],
];
