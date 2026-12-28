<?php

return [
    'prose' => [
        'p1' => 'Button Group places related buttons, inputs, selects and text labels in one joined control row.
    The group removes inner borders and rounding, aligns heights and keeps focus rings above the neighbors.',
    ],
    'examples' => [
        'basic-group' => [
            'title' => 'Basic group',
            'description' => 'Two or more buttons joined into one control. Use it for paired actions such as Back and Next, or for toolbar buttons.',
        ],
        'sizes' => [
            'title' => 'Sizes',
            'description' => 'Mix button sizes in the same group. The group stretches items to the tallest member and keeps the outer corners rounded.',
            'note' => 'Give all buttons the same height for an even row. A size mismatch is visible as taller and shorter segments.',
        ],
        'vertical-orientation' => [
            'title' => 'Vertical orientation',
            'description' => 'Set orientation=&quot;vertical&quot; for a stacked control. The group removes top and bottom borders and rounds the outer corners.',
            'note' => 'A vertical group keeps its width to fit the content. Use it for zoom controls or compact tool palettes in side panels.',
        ],
        'separator-and-text' => [
            'title' => 'Separator and text',
            'description' => 'Add a separator between actions, or a text label that looks like a muted input prefix or suffix.',
            'note' => 'Use <code>orientation=&quot;vertical&quot;</code> (the default) for a separator inside a horizontal group, and <code>orientation=&quot;horizontal&quot;</code> inside a vertical group.',
        ],
        'with-select-and-nested-groups' => [
            'title' => 'With Select and nested groups',
            'description' => 'Combine a Select trigger with a button, or place one Button Group inside another. Nested groups get a small gap automatically.',
            'note' => 'The group removes the width of a Select trigger without a width class, so it fits its content. Add <code>class=&quot;w-...&quot;</code> to the trigger to make it wider.',
        ],
        'disabled-items' => [
            'title' => 'Disabled items',
            'description' => 'Disable one or all controls inside the group. Disabled buttons keep the joined border and do not receive focus.',
        ],
    ],
    'api' => [
        'x-ui::button-group' => [
            'description' => 'renders a role="group" container and joins its direct children.',
            'props' => [
                'orientation' => 'Layout direction: horizontal or vertical. Sets data-orientation.',
                'class' => 'Merged with the base classes.',
                'role, aria-*, data-*, x-*' => 'Passed to the root div.',
            ],
            'slots' => [
                'default' => 'Buttons, ButtonGroupText, ButtonGroupSeparator, Input, Select or a nested Button Group.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc space-y-1 pl-5">
        <li><code>x-ui::button-group-text</code> — muted label block. Props: <code>href</code>, <code>as</code>; renders an anchor when <code>href</code> or <code>as=&quot;a&quot;</code> is set.</li>
        <li><code>x-ui::button-group-separator</code> — thin divider. Prop: <code>orientation</code> (<code>vertical</code> by default, <code>horizontal</code> for vertical groups).</li>
      </ul>
      <p class="mt-2">Nested Button Groups are supported and get <code>gap-2</code>. The group has no JavaScript; all state comes from its children.</p>',
        ],
    ],
];
