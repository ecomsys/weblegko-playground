<?php

return [
    'prose' => [
        'p1' => 'Toggle is a two-state button for formatting options and view switches. It keeps its pressed state in Alpine, exposes it through <code>aria-pressed</code> and <code>data-state</code>, and sends a <code>ui-toggle-change</code> event on every change.',
    ],
    'examples' => [
        'variants-and-sizes' => [
            'title' => 'Variants and sizes',
            'description' => 'Two variants (default and outline) and three sizes (sm, default and lg). Use default for toolbars and outline when the toggle sits on a white or card background.',
        ],
        'pressed-and-disabled-states' => [
            'title' => 'Pressed and disabled states',
            'description' => 'Use the pressed prop for the initial state. A disabled toggle does not change and does not receive focus.',
            'note' => '<code>pressed</code> is only the initial value. After Alpine starts, the component manages the state itself and reports changes through the event.',
        ],
        'reaction-on-change' => [
            'title' => 'Reaction on change',
            'description' => 'Listen to the ui-toggle-change event to keep your own state in sync, show a counter or send a request. The event detail contains the pressed boolean.',
            'note' => 'The event bubbles from the toggle. Use <code>x-on:ui-toggle-change=&quot;...&quot;</code> on any wrapper element.',
        ],
        'toolbar-composition' => [
            'title' => 'Toolbar composition',
            'description' => 'Place several toggles in an accessible toolbar. Each toggle keeps its own pressed state and the toolbar groups them for screen readers.',
            'note' => 'Set <code>role=&quot;toolbar&quot;</code> and <code>aria-label</code> on the wrapper. Icon-only toggles need their own <code>aria-label</code>.',
        ],
        'custom-classes-and-form-values' => [
            'title' => 'Custom classes and form values',
            'description' => 'Pass any classes to change the look. Toggle renders a button with type=&quot;button&quot;, so it does not submit a form. To submit its state, mirror it into a hidden input.',
            'note' => 'Bind a hidden input with <code>x-bind:value</code> and listen to the event. This keeps the form slim and the toggle accessible.',
        ],
    ],
    'api' => [
        'x-ui::toggle' => [
            'description' => 'renders a button with aria-pressed and data-state managed by Alpine.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the component\'s internal classes via Tailwind Merge.',
                'variant' => 'Visual variant: default or outline.',
                'size' => 'Size: sm, default or lg.',
                'pressed' => 'Initial pressed state. After init, the state is managed by Alpine.',
                'disabled' => 'Disables the button.',
                'type' => 'Native button type.',
            ],
            'events' => [
                'ui-toggle-change' => 'Dispatched on every state change. Bubbles.',
            ],
            'slots' => [
                'default' => 'Label, icon or both.',
            ],
            'notes' => 'Other attributes (<code>class</code>, <code>aria-label</code>, <code>data-*</code>, <code>x-on:*</code>) are passed to the button. <code>aria-pressed</code> and <code>data-state</code> (<code>on</code> / <code>off</code>) update automatically. There is no <code>asChild</code>.',
        ],
    ],
];
