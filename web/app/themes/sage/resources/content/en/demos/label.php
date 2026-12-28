<?php

return [
    'prose' => [
        'p1' => 'Label is a styled native <code>&lt;label&gt;</code> for form controls. Connect it to a control with <code>for</code> and an <code>id</code> so a click on the label focuses or toggles the control.',
    ],
    'examples' => [
        'basic-label' => [
            'title' => 'Basic label',
            'description' => 'Use the same value in the label for attribute and the control id. The label becomes part of the click target, which is important on mobile.',
        ],
        'with-checkbox-and-switch' => [
            'title' => 'With checkbox and switch',
            'description' => 'A label next to a control increases the click area. Wrap both in a flex row with a small gap. Radio Group composition is shown on its own page.',
        ],
        'required-marker-and-extra-text' => [
            'title' => 'Required marker and extra text',
            'description' => 'Add a required marker or a helper hint inside the label. Put a hint below the field with Field Description; do not overload the label text.',
        ],
        'disabled-with-field' => [
            'title' => 'Disabled with Field',
            'description' => 'Label has peer-disabled styles, but when the control is not a direct sibling the peer selector cannot match. Use FieldLabel inside Field with data-disabled=&quot;true&quot; to dim the label with the field.',
            'note' => '<code>FieldLabel</code> is the label variant for forms. It gets the dimmed look from <code>group-data-[disabled=true]/field:opacity-50</code>.',
        ],
        'custom-classes' => [
            'title' => 'Custom classes',
            'description' => 'Label accepts any Tailwind classes. Use it for small captions, uppercase section labels or labels with icons.',
        ],
    ],
    'api' => [
        'x-ui::label' => [
            'description' => 'renders a native label element with form label styles.',
            'props' => [
                'for' => 'The id of the control the label belongs to.',
                'class' => 'Merged with the base classes.',
                'other attributes' => 'Passed to the label element.',
            ],
            'slots' => [
                'default' => 'Label text, an icon or a small hint.',
            ],
            'notes' => 'Label has no JavaScript, no props and no events. It dims when the previous sibling has the <code>peer</code> class and is disabled. For forms with buttons, checkboxes or radio groups, use <code>x-ui::field-label</code> inside <code>x-ui::field</code> so the label, description and error share one layout and the disabled state.',
        ],
    ],
];
