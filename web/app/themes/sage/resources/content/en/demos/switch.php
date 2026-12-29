<?php

return [
    'prose' => [
        'p1' => 'Switch is a native checkbox with <code>role=&quot;switch&quot;</code> and a styled track and thumb. It works in forms, follows the theme, updates <code>data-state</code> and dispatches <code>ui-switch-change</code>.',
    ],
    'examples' => [
        'basic-switches' => [
            'title' => 'Basic switches',
            'description' => 'Connect a Label with for to the switch id. An initial checked state is set with the checked prop.',
        ],
        'sizes-and-disabled' => [
            'title' => 'Sizes and disabled',
            'description' => 'Two sizes are available: default and sm. Disabled switches cannot be changed and do not receive focus.',
        ],
        'with-field-title-and-description' => [
            'title' => 'With Field, title and description',
            'description' => 'Use a horizontal Field with Field Content to place a title and a longer description next to the switch. This is the best layout for settings pages.',
        ],
        'reaction-on-change' => [
            'title' => 'Reaction on change',
            'description' => 'The switch sends ui-switch-change with the new checked boolean. Use it to show a status, reveal related fields or save the setting at once.',
        ],
        'inside-a-form' => [
            'title' => 'Inside a form',
            'description' => 'Switch is a native checkbox, so it submits its name and value when it is on and sends nothing when it is off. This example reads FormData on submit.',
        ],
    ],
    'api' => [
        'x-ui::switch' => [
            'description' => 'renders a hidden native checkbox with role="switch" and a styled track and thumb.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the component\'s internal classes via Tailwind Merge.',
                'id' => 'Id of the native input; connect a label with for.',
                'name' => 'Form field name.',
                'value' => 'Value submitted when the switch is on.',
                'checked' => 'Initial state.',
                'disabled' => 'Disables the switch.',
                'size' => 'Size: default or sm.',
            ],
            'events' => [
                'ui-switch-change' => 'Dispatched on user change. Bubbles.',
            ],
            'notes' => 'Other attributes go to the native input (<code>required</code>, <code>aria-label</code>, <code>x-on:change</code>), except <code>class</code>, which is applied to the visual track. <code>data-state</code> on the track and thumb is <code>checked</code> or <code>unchecked</code> and updates on every change. The component is registered as <code>ui::switch</code> because <code>Switch</code> is a reserved word in PHP. It has no label of its own: pair it with <code>x-ui::label</code> or <code>x-ui::field</code>.',
        ],
    ],
];
