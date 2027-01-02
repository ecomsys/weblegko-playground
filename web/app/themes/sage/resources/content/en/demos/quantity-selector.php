<?php

return [
    'prose' => [
        'p1' => 'Quantity Selector is a product quantity control from the <strong>Addons</strong> category. It combines decrement and increment buttons with a numeric input, respects limits and steps, and submits its value as a normal form field.',
    ],
    'examples' => [
        'basic-quantity' => [
            'title' => 'Basic quantity selector',
            'description' => 'Use the minus and plus buttons or type a number directly. The value is clamped on blur and when the buttons are used.',
            'note' => 'Keyboard: ArrowUp increases and ArrowDown decreases the value. The buttons are disabled at the minimum and maximum limits.',
        ],
        'min-max-step' => [
            'title' => 'Minimum, maximum and step',
            'description' => '<code>min</code> and <code>max</code> limit the value, and <code>step</code> sets the increment of the buttons. For example, step 5 with min 5 produces 5, 10, 15 and so on.',
            'note' => 'Direct input is rounded to the limits on blur. Steps are applied to the buttons.',
        ],
        'sizes' => [
            'title' => 'Sizes',
            'description' => 'Three sizes are available: <code>sm</code>, <code>default</code> and <code>lg</code>.',
            'note' => 'The input and buttons stay aligned to the same height in every size.',
        ],
        'states' => [
            'title' => 'Disabled, read-only and invalid',
            'description' => '<code>disabled</code> blocks the buttons and the input. <code>readonly</code> keeps the value visible and focusable but blocks changes. <code>invalid</code> sets <code>aria-invalid=&quot;true&quot;</code> and destructive borders.',
            'note' => 'Use <code>x-ui::field</code> around the component to show a label, description and error message.',
        ],
        'inside-a-form' => [
            'title' => 'Inside a form',
            'description' => 'The numeric input has a <code>name</code>, so its value submits with the form. The <code>min</code>, <code>max</code> and <code>step</code> attributes are also present on the input.',
            'note' => 'Connect a Field Label with <code>for</code> and the component <code>id</code>.',
        ],
    ],
    'api' => [
        'x-ui::quantity-selector' => [
            'description' => 'renders decrement and increment buttons and a numeric input.',
            'props' => [
                'name' => 'Form field name for the numeric input.',
                'value' => 'Initial value, clamped to min and max.',
                'min' => 'Minimum allowed value.',
                'max' => 'Maximum allowed value. Without it the upper limit is open.',
                'step' => 'Increment used by the buttons and arrow keys.',
                'disabled' => 'Disables the buttons and the input.',
                'readonly' => 'Shows the value but blocks changes.',
                'invalid' => 'Enables the error state and aria-invalid.',
                'id' => 'Id of the numeric input; connect a Field Label with for.',
                'size' => 'Control size: sm, default or lg.',
                'decreaseLabel' => 'Accessible label for the decrement button.',
                'increaseLabel' => 'Accessible label for the increment button.',
                'class' => 'Custom Tailwind classes merged with the root classes.',
            ],
            'events' => [
                'ui-quantity-change' => 'Dispatched when the value changes. Contains value as a number. Bubbles.',
            ],
            'slots' => [
                '—' => 'No slots. The component renders its own controls.',
            ],
            'notes' => '<p>The input uses <code>inputmode=&quot;numeric&quot;</code>, so mobile keyboards show digits. Non-numeric characters are ignored while typing.</p>',
        ],
    ],
];
