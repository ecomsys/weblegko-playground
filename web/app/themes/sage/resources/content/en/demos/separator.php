<?php

return [
    'prose' => [
        'p1' => 'Separator draws a thin divider between groups of content. Use it to split sections of a page, list rows or controls in a toolbar. It has a horizontal and a vertical orientation and is purely visual: it does not add margin, so control spacing with a parent flex or grid gap.',
    ],
    'examples' => [
        'horizontal-separator' => [
            'title' => 'Horizontal separator',
            'description' => 'The default horizontal separator takes the full width of its container and is one pixel high. Place it between blocks, or add vertical margin with spacing utilities on its class.',
            'note' => 'The separator exposes role=&quot;separator&quot; and aria-orientation, so assistive technology can announce the division between sections.',
        ],
        'vertical-separator' => [
            'title' => 'Vertical separator',
            'description' => 'Set orientation=&quot;vertical&quot; to divide controls in a horizontal row. The separator stretches to the height of the flex row (align-items: stretch); give the row a fixed height or vertical padding if the content is short.',
            'note' => 'Vertical separators are zero-width-looking dividers — width: 1px and self-stretch. Use them between links in a footer or actions in a toolbar.',
        ],
        'in-a-menu-or-toolbar' => [
            'title' => 'In a menu or toolbar',
            'description' => 'Use Separator between groups of items inside a card or toolbar. It accepts classes, so you can adjust colour or spacing with utilities like my-2 or bg-border/60.',
            'note' => 'Separator has no decorative-only switch and no label slot. For a divider with a centred label, build it from flex items with your own lines.',
        ],
    ],
    'api' => [
        'x-ui::separator' => [
            'description' => 'visual divider between groups of content.',
            'props' => [
                'orientation' => 'horizontal or vertical. Any other value renders horizontal styling while the attribute value is written as given.',
                'class' => 'Merged with the root classes; use for colour, height or margins.',
                'any attributes' => 'Passed to the root element.',
            ],
            'notes' => '<p>The separator is a plain <code>div</code> with <code>role=&quot;separator&quot;</code>, <code>aria-orientation</code>, <code>data-slot=&quot;separator&quot;</code> and <code>data-orientation</code>. It has no children and no events. It uses <code>bg-border</code>; override with a background utility on <code>class</code> if needed.</p>
      <p class="mt-2">Horizontal separator: <code>h-px w-full</code>. Vertical separator: <code>w-px self-stretch</code>, so it is visible only inside a flex/grid row with a height (set <code>h-*</code> on it when the row height is driven by text). Separator does not add spacing; put <code>space-y-*</code>, <code>gap-*</code> or margins on the parent or the separator.</p>
      <p class="mt-2">Limitations: no <code>decorative</code>/<code>aria-hidden</code> prop and no label slot. For a labelled divider, compose your own flex row. It is not interactive and never takes focus.</p>',
        ],
    ],
];
