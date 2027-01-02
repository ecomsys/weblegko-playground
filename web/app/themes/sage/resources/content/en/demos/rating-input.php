<?php

return [
    'prose' => [
        'p1' => 'Rating Input is an interactive rating component from the <strong>Addons</strong> category. It shows hover preview, supports mouse, touch and keyboard, and submits the selected rating through a hidden input when <code>name</code> is set.',
    ],
    'examples' => [
        'basic-rating-input' => [
            'title' => 'Basic rating input',
            'description' => 'Hover over a star to preview the rating, click to select it. Click the selected star again to clear the rating when <code>allow-clear</code> is true.',
            'note' => 'Keyboard: ArrowLeft/ArrowRight/ArrowUp/ArrowDown change the value, Home and End go to the first or last star, Delete or Backspace clear the value.',
        ],
        'sizes' => [
            'title' => 'Sizes',
            'description' => 'Three sizes are available: <code>sm</code>, <code>default</code> and <code>lg</code>.',
            'note' => 'The hit area grows with the star size, which makes the component easier to use on touch screens.',
        ],
        'custom-max' => [
            'title' => 'Custom maximum',
            'description' => 'Set <code>max</code> to change the number of stars, for example 10 for a score out of ten.',
            'note' => 'The accessible label of each star is built from the current maximum: «7 of 10».',
        ],
        'states' => [
            'title' => 'Disabled, read-only and invalid',
            'description' => '<code>disabled</code> blocks interaction and removes the control from the tab order. <code>readonly</code> keeps the value visible and focusable but blocks changes. <code>invalid</code> sets <code>aria-invalid=&quot;true&quot;</code>.',
            'note' => 'Combine with <code>x-ui::field</code> and <code>x-ui::field-error</code> for error messages.',
        ],
        'inside-a-form' => [
            'title' => 'Inside a form',
            'description' => 'When <code>name</code> is provided, a hidden input submits the selected value. The hidden input is disabled together with the component.',
            'note' => 'The submitted value is an integer. An unselected rating submits an empty value.',
        ],
    ],
    'api' => [
        'x-ui::rating-input' => [
            'description' => 'renders an interactive star rating with radiogroup semantics and an optional hidden input.',
            'props' => [
                'name' => 'Form field name for the hidden input.',
                'value' => 'Initial rating value.',
                'max' => 'Number of stars (1–10).',
                'size' => 'Star size: sm, default or lg.',
                'disabled' => 'Disables interaction and the hidden input.',
                'readonly' => 'Shows the rating but blocks changes.',
                'invalid' => 'Sets aria-invalid and the invalid state.',
                'required' => 'Marks the rating as required.',
                'allowClear' => 'Allows clearing the rating by clicking the selected star or pressing Delete/Backspace.',
                'id' => 'Id of the control; useful for a Field Label.',
                'label' => 'Accessible label for the radiogroup.',
                'ariaLabel' => 'Overrides the accessible label when set.',
                'class' => 'Custom Tailwind classes merged with the root classes.',
            ],
            'events' => [
                'ui-rating-change' => 'Dispatched when the rating changes or is cleared. Contains value. Bubbles.',
            ],
            'slots' => [
                '—' => 'No slots. The component renders its own stars.',
            ],
            'notes' => '<p>The stars use <code>role=&quot;radio&quot;</code> inside a <code>role=&quot;radiogroup&quot;</code> with a roving tabindex. Hover and focus preview the rating, but the value changes only on click, Space or Enter.</p>',
        ],
    ],
];
