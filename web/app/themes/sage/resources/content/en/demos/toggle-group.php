<?php

return [
    'prose' => [
        'p1' => 'Toggle Group joins several toggles into one control. It works in single and multiple mode, supports horizontal and vertical orientation, inherits <code>variant</code> and <code>size</code> from the group, and supports a joined segmented look with <code>spacing="0"</code>.',
    ],
    'examples' => [
        'single-selection' => [
            'title' => 'Single selection',
            'description' => 'By default only one item can be active. Clicking the active item again clears the selection. Use it for text alignment or view modes.',
        ],
        'multiple-selection' => [
            'title' => 'Multiple selection',
            'description' => 'Set type=&quot;multiple&quot; to allow several active items. Use it for formatting toolbars and filters.',
            'note' => 'Items without <code>variant</code> and <code>size</code> inherit them from the group. You can still override both on one item.',
        ],
        'sizes-and-variant-inheritance' => [
            'title' => 'Sizes and variant inheritance',
            'description' => 'Set variant and size once on the group. All items follow the group values, including the outline border and the small height.',
            'note' => 'Spacing is controlled by the <code>spacing</code> prop (default <code>2</code>, in Tailwind spacing units). The group sets the <code>--gap</code> variable and uses it for the gap.',
        ],
        'vertical-orientation' => [
            'title' => 'Vertical orientation',
            'description' => 'Use orientation=&quot;vertical&quot; for stacked controls, for example zoom buttons or compact settings in a side panel. Arrow keys then move focus up and down.',
        ],
        'keyboard-navigation' => [
            'title' => 'Keyboard navigation',
            'description' => 'Arrow Left and Arrow Right move focus in a horizontal group; Arrow Up and Arrow Down move focus in a vertical group. Home and End jump to the first and last enabled item.',
            'note' => 'Disabled items are skipped. Focus moves without changing the value — press Space or Enter on the focused item to toggle it.',
        ],
        'reaction-on-change' => [
            'title' => 'Reaction on change',
            'description' => 'The group sends a ui-toggle-group-change event with the current value array. Use it to filter a list, to show the selection or to submit data.',
            'note' => 'In single mode the value array has zero or one item. In multiple mode it has every active value. The detail also includes the group <code>type</code>.',
        ],
    ],
    'api' => [
        'x-ui::toggle-group' => [
            'description' => 'renders a role="group" container with Alpine state for its items.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the component\'s internal classes via Tailwind Merge.',
                'type' => 'Selection mode: single or multiple.',
                'value' => 'Initial selected value (string) or values (array).',
                'orientation' => 'Layout and keyboard axis: horizontal or vertical.',
                'variant' => 'Default item variant: default or outline. Items inherit it unless they set their own.',
                'size' => 'Default item size: sm, default or lg.',
                'spacing' => 'Gap between items in Tailwind spacing units. Set 0 for a joined segmented control.',
            ],
            'events' => [
                'ui-toggle-group-change' => 'Dispatched when an item changes. Bubbles.',
            ],
            'slots' => [
                'default' => 'Toggle Group Item components.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponent: x-ui::toggle-group-item</p>
      <ul class="mt-2 list-disc space-y-1 pl-5">
        <li><code>value</code> (string, required) — item value used in the group state and event.</li>
        <li><code>variant</code>, <code>size</code> (string, optional) — override the group value for one item.</li>
        <li><code>disabled</code> (bool) — skip in interaction and keyboard navigation.</li>
        <li><code>type</code> (string, default <code>button</code>) — native button type.</li>
      </ul>
      <p class="mt-2">Items without <code>variant</code> and <code>size</code> inherit them from the group. The group sends <code>aria-label</code> friendly <code>role=&quot;group&quot;</code>; give each group a label when there are several on a page.</p>',
        ],
    ],
];
