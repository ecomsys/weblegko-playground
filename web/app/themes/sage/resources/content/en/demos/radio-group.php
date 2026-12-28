<?php

return [
    'prose' => [
        'p1' => 'Radio Group is a set of native radio inputs that share one name and value. Only one option can be selected, arrow keys move the selection, and the group sends <code>ui-radio-group-change</code> when the value changes. Use <code>orientation</code> to switch between vertical and horizontal layout.',
    ],
    'examples' => [
        'basic-group' => [
            'title' => 'Basic group',
            'description' => 'Set name and an initial value on the group. Each Radio Group Item has a value and an optional id; connect labels with for. Only one radio in the group is checked at a time.',
        ],
        'states' => [
            'title' => 'States',
            'description' => 'Checked, unchecked, disabled unchecked and disabled checked. The selected circle uses the primary color in light and dark themes, and the inner dot uses the primary foreground color. Tab focus shows the ring.',
        ],
        'horizontal-and-vertical-orientation' => [
            'title' => 'Horizontal and vertical orientation',
            'description' => 'Set orientation to horizontal to get a flex row with wrapping, or leave the default vertical layout (grid). The root gets data-orientation and aria-orientation. For more columns, add grid-cols-* classes to the vertical group.',
        ],
        'disabled-items' => [
            'title' => 'Disabled items',
            'description' => 'Set disabled on one item to block it, or disable the whole group with a fieldset and native disabled attributes. Disabled options are skipped by the arrow keys.',
        ],
        'with-field-set-and-descriptions' => [
            'title' => 'With Field Set and descriptions',
            'description' => 'Compose Radio Group with Field Set, Field Legend and horizontal Field rows to add a title and a description to each option. This is the recommended layout for settings pages.',
        ],
        'reaction-on-change' => [
            'title' => 'Reaction on change',
            'description' => 'Listen to ui-radio-group-change to show the current value or load related fields. The event detail contains the selected value string.',
        ],
        'keyboard-navigation' => [
            'title' => 'Keyboard navigation',
            'description' => 'Native radio inputs handle the keyboard for you: Tab enters the group, Arrow keys move the selection to the previous or next enabled option, and Space selects the focused option. In a horizontal group use Arrow Left/Right; in a vertical group use Arrow Up/Down. Disabled options are skipped.',
        ],
        'form-submission' => [
            'title' => 'Form submission',
            'description' => 'Each option is a native radio input with a shared name, so the checked value is included in FormData without a hidden input. The form below shows the submitted value.',
        ],
    ],
    'api' => [
        'x-ui::radio-group' => [
            'description' => 'renders a role="radiogroup" container with a shared Alpine value and native radio inputs.',
            'props' => [
                'name' => 'Shared name attribute of the native radio inputs.',
                'value' => 'Initial selected value.',
                'orientation' => 'Layout direction: vertical (grid) or horizontal (flex row). Sets data-orientation and aria-orientation.',
                'class' => 'Merged with the base classes: grid w-full gap-2 for vertical, flex w-full flex-row flex-wrap items-center gap-2 for horizontal. Add grid-cols-* classes for a multi-column vertical group.',
            ],
            'events' => [
                'ui-radio-group-change' => 'Dispatched when the selected value changes (click, label, keyboard or x-model update). Bubbles.',
            ],
            'slots' => [
                'default' => 'Radio Group Item elements, usually wrapped in a flex row with a Label.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponent: x-ui::radio-group-item</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>value</code> (string, required) — value sent when this option is selected.</li>
        <li><code>id</code> (string, optional) — id of the native input for <code>label for</code>.</li>
        <li><code>disabled</code> (bool) — blocks this option and skips it in keyboard navigation.</li>
      </ul>
      <p class="mt-2">Each item renders a hidden native radio input with <code>x-model="value"</code>, so native keyboard behavior, single selection per name and form submission work. Checked circles use <code>primary</code> as background and <code>primary-foreground</code> as the inner dot in both light and dark themes. <code>class</code> is applied to the visual circle; other attributes go to the input. There is no separate description prop: use <code>Field</code> with <code>FieldContent</code> for descriptions. The group is uncontrolled: set the initial <code>value</code> and listen to <code>ui-radio-group-change</code> for updates.</p>',
        ],
    ],
];
