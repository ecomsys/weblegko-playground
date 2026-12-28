<?php

return [
    'prose' => [
        'p1' => 'Native Select is a styled native <code>&lt;select&gt;</code>. It uses the browser menu on every device, supports option groups, works without JavaScript and submits directly with a form.',
    ],
    'examples' => [
        'basic-native-select' => [
            'title' => 'Basic native select',
            'description' => 'Put Native Select Option items inside Native Select. The native select has a chevron icon on the right and keeps the browser keyboard behavior: arrows, Home, End and type-ahead.',
            'note' => 'Use <code>aria-label</code> when there is no visible label. For a visible label, wrap the select in Field or connect a Label with <code>for</code> and <code>id</code>.',
        ],
        'option-groups-and-disabled-options' => [
            'title' => 'Option groups and disabled options',
            'description' => 'Use Native Select Opt Group with a label to group options. Set disabled on a single option or on the whole optgroup to block selection.',
        ],
        'sizes-and-widths' => [
            'title' => 'Sizes and widths',
            'description' => 'Native Select has two sizes: default (h-8) and sm (h-7). Change the width with a Tailwind class on the component.',
        ],
        'disabled-invalid-and-field' => [
            'title' => 'Disabled, invalid and Field',
            'description' => 'Disable the select with the native disabled attribute. Use aria-invalid=&quot;true&quot; for validation errors and Field to add a label, a description and an error message.',
        ],
        'reactive-value-and-form-submission' => [
            'title' => 'Reactive value and form submission',
            'description' => 'Bind the select with x-model to show the current value, and submit the same select in a form. Native Select accepts x-model and all Alpine attributes on the select element.',
        ],
        'inside-a-form' => [
            'title' => 'Inside a form',
            'description' => 'Native Select needs no JavaScript to submit. The form handler reads FormData, so the selected value appears as a normal form field.',
        ],
    ],
    'api' => [
        'x-ui::native-select' => [
            'description' => 'renders a wrapper with a styled native select and a chevron icon.',
            'props' => [
                'size' => 'Size: default (h-8) or sm (h-7).',
                'class' => 'Applied to the wrapper; the select fills its width. Use w-* classes.',
                'other attributes' => 'Passed to the native select: id, name, required, disabled, multiple, aria-label, aria-invalid, x-model, x-on:*.',
            ],
            'events' => [
                'change' => 'Native select change event; use x-on:change or x-model.',
            ],
            'slots' => [
                'default' => 'Native Select Option and Native Select Opt Group elements.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::native-select-option</code> — native <code>option</code>; attributes <code>value</code>, <code>disabled</code>, <code>selected</code> pass through.</li>
        <li><code>x-ui::native-select-optgroup</code> — native <code>optgroup</code>; prop/attribute <code>label</code> and <code>disabled</code>.</li>
      </ul>
      <p class="mt-2">Native Select has no JavaScript of its own. It uses the operating system menu, which is best on mobile and inside dense forms. For a custom menu with icons and type-ahead use <code>x-ui::select</code>.</p>',
        ],
    ],
];
