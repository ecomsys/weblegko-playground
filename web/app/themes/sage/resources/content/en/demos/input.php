<?php

return [
    'prose' => [
        'p1' => 'Input is a native single-line field with Tailwind styles for focus, disabled and invalid states. It accepts every native attribute, native events and Alpine <code>x-model</code>.',
    ],
    'examples' => [
        'basic-input-and-types' => [
            'title' => 'Basic input and types',
            'description' => 'Set type to get the native browser behavior: email validation, hidden password text, number controls and so on. Use value for the initial value and placeholder for a hint.',
        ],
        'file-input' => [
            'title' => 'File input',
            'description' => 'Use type=&quot;file&quot; to pick files. The input styles the native file button with the file: variant and keeps the chosen file name next to it.',
        ],
        'states-disabled-readonly-invalid' => [
            'title' => 'States: disabled, readonly, invalid',
            'description' => 'Disabled blocks interaction and dims the field. readOnly keeps the value visible and focusable but not editable. aria-invalid=&quot;true&quot; adds the destructive border and ring for validation errors.',
        ],
        'with-field-label-and-error' => [
            'title' => 'With Field, Label and error',
            'description' => 'Wrap the input with Field to add a label, a description and a validation message. The description and the error sit under the field with even spacing.',
            'note' => 'Pass <code>aria-invalid=&quot;true&quot;</code> to the input and <code>invalid</code> to Field, or use <code>FieldError</code> with an array of messages. More examples are on the Field page.',
        ],
        'live-value-and-character-counter' => [
            'title' => 'Live value and character counter',
            'description' => 'Bind the input with x-model to show the current value and the length of the text. maxlength limits typing in the browser, and the counter shows how many characters are left.',
            'note' => '<code>x-model</code> works because all extra attributes are passed to the native input. No extra JavaScript is needed.',
        ],
        'size-shape-and-custom-classes' => [
            'title' => 'Size, shape and custom classes',
            'description' => 'Input has one default height (h-8). Change height, width or shape with Tailwind classes. The class is merged with the base styles.',
        ],
        'native-form-validation' => [
            'title' => 'Native form validation',
            'description' => 'Input works inside a plain HTML form. required and type=&quot;email&quot; trigger the browser validation before submit; the submit handler runs only when the data is valid.',
        ],
        'number-input' => [
            'title' => 'Number input',
            'description' => 'type="number" shows native increment and decrement spinners. min, max and step are supported; the browser blocks out-of-range values on form submission.',
            'note' => 'Spinners are styled with CSS while keeping native behavior in Chrome, Firefox and Safari.',
        ],
        'date-and-time' => [
            'title' => 'Date and time',
            'description' => 'Native controls for date, datetime-local and time. Browser calendars and clocks are preserved; padding is tuned so text does not overlap.',
        ],
        'other-types' => [
            'title' => 'Other types',
            'description' => 'color, range, url, tel, month, week and hidden are supported. Hidden inputs get no styles; range and color use native controls.',
        ],
    ],
    'api' => [
        'x-ui::input' => [
            'description' => 'renders a native input with base field styles.',
            'props' => [
                'type' => 'Native input type: text, email, password, number, search, url, tel, file and others.',
                'value' => 'Native value attribute; passed through with the attributes.',
                'class' => 'Merged with the base classes (height, radius, width, borders).',
                'other attributes' => 'All native input attributes are passed to the input: id, name, placeholder, required, disabled, readonly, min, max, maxlength, pattern, autocomplete, aria-*, x-model, x-on:*.',
            ],
            'events' => [
                'input / change' => 'Native input events. Use x-on:input or x-model on the component.',
            ],
            'notes' => 'Input has no JavaScript of its own. Focus styles use <code>focus-visible</code>; validation errors use <code>aria-invalid=&quot;true&quot;</code>. There are no size variants: change the height or width with Tailwind classes. For icon add-ons and buttons use <code>x-ui::input-group</code>.',
        ],
    ],
];
