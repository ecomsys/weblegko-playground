<?php

return [
    'prose' => [
        'p1' => 'Color Swatches is a color selection component from the <strong>Addons</strong> category. It shows selectable color swatches with selected and disabled states, optional labels, tooltips, keyboard navigation and form integration.',
    ],
    'examples' => [
        'basic-swatches' => [
            'title' => 'Basic swatches',
            'description' => 'Each option has a <code>value</code>, a <code>label</code> and a <code>color</code>. The selected swatch gets a focus ring and the aria-checked state.',
            'note' => 'Hover or focus a swatch to see its label as a tooltip. The label is also used as the accessible name.',
        ],
        'shapes' => [
            'title' => 'Shapes',
            'description' => 'Set <code>shape</code> to <code>circle</code>, <code>rounded</code> or <code>square</code>.',
            'note' => 'The shape applies to the swatch itself and to the disabled strike through line.',
        ],
        'sizes' => [
            'title' => 'Sizes',
            'description' => 'Three sizes are available: <code>sm</code>, <code>default</code> and <code>lg</code>.',
            'note' => 'Use <code>lg</code> when colors carry important meaning, for example on product pages.',
        ],
        'labels-disabled' => [
            'title' => 'Labels and disabled options',
            'description' => 'Set <code>show-labels</code> to display labels under the swatches. Options with <code>disabled</code> are removed from keyboard navigation and get a strike through line.',
            'note' => 'The <code>disabled</code> prop on the component disables all swatches at once.',
        ],
        'inside-a-form' => [
            'title' => 'Inside a form',
            'description' => 'With <code>name</code> set, a hidden input submits the selected value. Arrow keys move between enabled options, Home and End jump to the first or last option.',
            'note' => 'The radio group keeps a roving tabindex, so Tab moves to the next form control.',
        ],
    ],
    'api' => [
        'x-ui::color-swatches' => [
            'description' => 'renders a radiogroup of color swatches with an optional hidden input.',
            'props' => [
                'name' => 'Form field name for the hidden input.',
                'value' => 'Selected option value.',
                'options' => 'Array of options with value, label, color and optional disabled flag.',
                'shape' => 'Swatch shape: circle, rounded or square.',
                'size' => 'Swatch size: sm, default or lg.',
                'disabled' => 'Disables the whole group.',
                'readonly' => 'Shows the selection but blocks changes.',
                'invalid' => 'Enables the error state and aria-invalid.',
                'required' => 'Marks the group as required.',
                'showLabels' => 'Shows labels under the swatches instead of tooltip only.',
                'label' => 'Accessible label for the radiogroup.',
                'class' => 'Custom Tailwind classes merged with the root classes.',
            ],
            'events' => [
                'ui-color-change' => 'Dispatched when the selected color changes. Contains value. Bubbles.',
            ],
            'slots' => [
                '—' => 'No slots. Swatches come from the options prop.',
            ],
            'notes' => '<p>The group uses <code>role=&quot;radiogroup&quot;</code> and each swatch uses <code>role=&quot;radio&quot;</code> with <code>aria-checked</code>. Disabled options are skipped by arrow navigation.</p>',
        ],
    ],
];
