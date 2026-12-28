<?php

return [
    'prose' => [
        'p1' => 'Textarea is a native multi-line field. It grows with its content thanks to <code>field-sizing-content</code>, starts at a minimum height and accepts all native attributes and Alpine directives.',
    ],
    'examples' => [
        'basic-textarea' => [
            'title' => 'Basic textarea',
            'description' => 'Set rows for the initial height, placeholder for a hint, and put the initial value inside the component slot.',
        ],
        'states-disabled-readonly-invalid' => [
            'title' => 'States: disabled, readonly, invalid',
            'description' => 'Disabled dims the field and blocks editing. readOnly keeps the text readable and selectable. aria-invalid=&quot;true&quot; shows the destructive border and ring.',
        ],
        'with-field-and-error' => [
            'title' => 'With Field and error',
            'description' => 'Compose Textarea with Field to add a label, description and validation message. The error text is announced with role=&quot;alert&quot;.',
        ],
        'auto-growing-textarea' => [
            'title' => 'Auto-growing textarea',
            'description' => 'The base class field-sizing-content lets the textarea grow as the text wraps. Add the text in the example to see it resize without scrollbars.',
            'note' => '<code>field-sizing-content</code> is supported in Chromium browsers. In other browsers the textarea falls back to a normal scrollable box with the <code>rows</code> height.',
        ],
        'live-character-counter' => [
            'title' => 'Live character counter',
            'description' => 'Bind the textarea with x-model and maxlength to show the live length. Use the same pattern to show a preview or to enable a submit button only when text exists.',
        ],
        'custom-height-and-resize' => [
            'title' => 'Custom height and resize',
            'description' => 'Override the minimum height with a min-h-* class. The textarea uses the browser resize handle by default; add resize-none or resize-y to change that.',
        ],
    ],
    'api' => [
        'x-ui::textarea' => [
            'description' => 'renders a native textarea with base field styles.',
            'props' => [
                'class' => 'Merged with the base classes (height, resize, width).',
                'other attributes' => 'All native textarea attributes: id, name, rows, placeholder, maxlength, required, disabled, readonly, aria-*, x-model, x-on:*.',
            ],
            'events' => [
                'input / change' => 'Native textarea events. Use x-on:input or x-model.',
            ],
            'slots' => [
                'default' => 'Initial text content of the textarea.',
            ],
            'notes' => 'Textarea has no JavaScript of its own. It uses <code>field-sizing-content</code> and <code>min-h-16</code>, so it grows with content. Validation errors use <code>aria-invalid=&quot;true&quot;</code>. For add-ons and buttons use <code>x-ui::input-group-textarea</code>.',
        ],
    ],
];
