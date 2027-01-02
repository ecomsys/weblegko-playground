<?php

return [
    'prose' => [
        'p1' => 'Field is a layout wrapper for one form control: label, control, description and error message. It supports vertical, horizontal and responsive orientation, an invalid state, and a full set of subcomponents for groups, fieldsets and radio groups.',
    ],
    'examples' => [
        'basic-field' => [
            'title' => 'Basic field',
            'description' => 'Put a Field Label, a control and a Field Description inside Field. The label and description get even vertical gaps and stay readable on any width.',
        ],
        'validation-errors' => [
            'title' => 'Validation errors',
            'description' => 'Set invalid on Field, aria-invalid="true" on the control, and pass messages to Field Error. One message renders as text; several messages render as a list. Add a Field Description for extra context.',
            'note' => '<code>Field Error</code> can also take a string array from validation, for example <code>:errors="$errors->get(\'username\')"</code>. The container has <code>role="alert"</code>, so screen readers announce new errors.',
        ],
        'interactive-validation' => [
            'title' => 'Interactive validation',
            'description' => 'A client-side form using Alpine.js. Validation runs on input and on submit. Errors are linked to their fields with aria-invalid and aria-describedby; a success state and reset are included.',
            'note' => 'No server is involved: all state lives in Alpine. Field Error keeps role="alert", so screen readers announce new errors.',
        ],
        'field-group' => [
            'title' => 'Field Group',
            'description' => 'Field Group stacks several fields with a larger gap. It is also a container query context, which the responsive orientation uses.',
        ],
        'horizontal-with-checkbox' => [
            'title' => 'Horizontal with checkbox',
            'description' => 'Use orientation="horizontal" to place a checkbox or switch next to text. Field Content holds Field Title and Field Description; the control aligns to the top line.',
        ],
        'responsive-orientation' => [
            'title' => 'Responsive orientation',
            'description' => 'orientation="responsive" places the label and the control in one row when the Field Group is wide enough, and stacks them on narrow screens. Resize the window to see it change.',
            'note' => 'The breakpoint is a container query (<code>@md/field-group</code>), not a viewport query. The Field Group must be the parent (or an ancestor) to provide the container.',
        ],
        'field-set-legend-and-separator' => [
            'title' => 'Field Set, Legend and Separator',
            'description' => 'Field Set groups related fields into a fieldset. Field Legend renders the section title; variant="label" makes it smaller like a label. Field Separator splits groups with an optional text marker.',
        ],
        'radio-group-in-field-set' => [
            'title' => 'Radio group in Field Set',
            'description' => 'Compose Radio Group with Field Set and Field Legend. Each option uses a horizontal Field with a description, so the helper text and the label move together.',
        ],
        'disabled-field' => [
            'title' => 'Disabled field',
            'description' => 'Add data-disabled="true" to Field to dim the label. Disable the control itself with the native disabled attribute.',
        ],
    ],
    'api' => [
        'x-ui::field' => [
            'description' => 'renders a role="group" layout wrapper for one form control.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the component\'s internal classes via Tailwind Merge.',
                'orientation' => 'Layout: vertical, horizontal or responsive (one row on wide Field Group containers).',
                'invalid' => 'Marks the field as invalid: sets data-invalid and the destructive text color.',
                'data-disabled' => 'Pass data-disabled="true" to dim labels and labels of nested fields.',
            ],
            'slots' => [
                'default' => 'Field Label, a control and Field Description / Field Error.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc space-y-1 pl-5">
        <li><code>x-ui::field-label</code> — native label with field spacing; props: <code>for</code>.</li>
        <li><code>x-ui::field-description</code> — muted helper text.</li>
        <li><code>x-ui::field-error</code> — error message with <code>role="alert"</code>; prop: <code>errors</code> (array of strings or objects with a <code>message</code> key); or use the default slot.</li>
        <li><code>x-ui::field-content</code> — flex column for Field Title + Field Description in horizontal fields.</li>
        <li><code>x-ui::field-title</code> — label-like title for checkbox, switch and radio options.</li>
        <li><code>x-ui::field-group</code> — vertical stack with a larger gap; container query context for responsive fields.</li>
        <li><code>x-ui::field-set</code> — native fieldset; <code>x-ui::field-legend</code> — legend with prop <code>variant</code> (<code>legend</code> or <code>label</code>).</li>
        <li><code>x-ui::field-separator</code> — separator with optional text in the default slot.</li>
      </ul>
      <p class="mt-2">All subcomponents forward attributes and have no JavaScript and no events.</p>',
        ],
    ],
];
