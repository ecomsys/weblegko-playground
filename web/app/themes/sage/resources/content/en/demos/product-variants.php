<?php

return [
    'prose' => [
        'p1' => 'Product Variants is a universal product option selector from the <strong>Addons</strong> category. It supports color swatches, text options such as size, multiple groups, selected and disabled values, unavailable combinations, clearing and form submission. It has no WooCommerce dependency.',
    ],
    'examples' => [
        'basic-variants' => [
            'title' => 'Basic variants',
            'description' => 'Each group has a <code>name</code>, a <code>label</code>, a <code>type</code> (<code>color</code> or <code>text</code>) and an <code>options</code> array. Color groups render swatches, text groups render buttons.',
            'note' => 'Clicking the selected option again clears it when <code>clearable</code> is true. The selected label appears next to the group name.',
        ],
        'unavailable-combinations' => [
            'title' => 'Unavailable combinations',
            'description' => 'Pass <code>unavailable</code> combinations such as <code>[&quot;color&quot; =&gt; &quot;red&quot;, &quot;size&quot; =&gt; &quot;l&quot;]</code>. An option is disabled when the selected values of the other groups form one of these combinations.',
            'note' => 'Options with <code>disabled</code> are removed from keyboard navigation. Unavailable options are dimmed and cannot be selected.',
        ],
        'clearable' => [
            'title' => 'Clearable selection',
            'description' => 'With no initial value selected, each group shows a Clear button after a choice is made. Click the selected option again or use the Clear button to reset the group.',
            'note' => 'Set <code>clearable=&quot;false&quot;</code> to keep a value always selected. Clear is hidden in disabled and read-only states.',
        ],
        'states' => [
            'title' => 'Disabled and read-only',
            'description' => '<code>disabled</code> blocks all groups and hidden inputs. <code>readonly</code> keeps the selection visible and focusable but blocks changes. <code>invalid</code> sets <code>aria-invalid=&quot;true&quot;</code> on the root.',
            'note' => 'Combine with <code>x-ui::field</code> for labels and error messages.',
        ],
        'inside-a-form' => [
            'title' => 'Inside a form',
            'description' => 'With <code>name</code> set, the component renders one hidden input per group: <code>name[group]</code>. Disabled and read-only states are respected.',
            'note' => 'The <code>ui-variants-change</code> event contains the whole values map, for example <code>{ color: &quot;black&quot;, size: &quot;m&quot; }</code>.',
        ],
    ],
    'api' => [
        'x-ui::product-variants' => [
            'description' => 'renders one or more option groups with radio semantics and form inputs.',
            'props' => [
                'groups' => 'Array of groups. Each group has name, label, type (color or text), options and optional value.',
                'name' => 'Base form name. Hidden inputs are named name[group].',
                'disabled' => 'Disables all groups and hidden inputs.',
                'readonly' => 'Shows the selection but blocks changes.',
                'invalid' => 'Enables the error state and aria-invalid.',
                'clearable' => 'Allows clearing a selected option and shows the Clear button.',
                'label' => 'Accessible label for the root group.',
                'unavailable' => 'Array of combinations that disable matching options, for example [\'color\' => \'red\', \'size\' => \'l\'].',
                'class' => 'Custom Tailwind classes merged with the root classes.',
            ],
            'events' => [
                'ui-variants-change' => 'Dispatched when any group changes. Contains values, a map of group name to value or null. Bubbles.',
            ],
            'slots' => [
                '—' => 'No slots. Groups and options come from props.',
            ],
            'notes' => '<p>Each group is a <code>role=&quot;radiogroup&quot;</code>. Arrow keys move between enabled options, Home and End jump to the first or last option. The color swatches follow the same visual rules as Color Swatches.</p>',
        ],
    ],
];
