<?php

return [
    'prose' => [
        'p1' => 'Kbd shows keyboard input and shortcuts. It renders a native <code>&lt;kbd&gt;</code> element, does not receive pointer events and is not selectable. Kbd Group joins several keys with a small gap.',
    ],
    'examples' => [
        'basic-key-hints' => [
            'title' => 'Basic key hints',
            'description' => 'Place Kbd next to a text label or inside a sentence. Each key gets its own element so screen readers and users can read the combination.',
        ],
        'kbd-group' => [
            'title' => 'Kbd Group',
            'description' => 'Wrap a key combination in Kbd Group to keep the keys together as one unit. Use it right-aligned in menu rows and search hints.',
        ],
        'shortcut-hint-in-a-search-field' => [
            'title' => 'Shortcut hint in a search field',
            'description' => 'Show the keyboard shortcut at the right side of an input. This is the most common use of Kbd: hints for power users in search and command bars.',
            'note' => 'The hint is decorative for mouse users. The input still has a normal <code>aria-label</code>; do not hide the input label behind Kbd only.',
        ],
        'inside-tooltip' => [
            'title' => 'Inside Tooltip',
            'description' => 'Kbd inside Tooltip Content automatically switches to a translucent background and the tooltip text color. Hover or focus the button to see it.',
        ],
        'custom-size-and-colors' => [
            'title' => 'Custom size and colors',
            'description' => 'Kbd accepts any classes. Change height, padding and colors for special cases, for example a highlighted key or a larger hint on a landing page.',
        ],
    ],
    'api' => [
        'x-ui::kbd' => [
            'description' => 'renders a native kbd element with compact key styles.',
            'props' => [
                'class' => 'Merged with the base classes.',
                'any attributes' => 'Passed to the kbd element (for example aria-label).',
                'children' => 'Key text or an icon.',
            ],
            'slots' => [
                'default' => 'Key name, symbol or content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponent: x-ui::kbd-group</p>
      <p class="mt-1">Renders a <code>&lt;kbd data-slot=&quot;kbd-group&quot;&gt;</code> wrapper with <code>inline-flex items-center gap-1</code>. Put several <code>x-ui::kbd</code> elements inside. Both components have no JavaScript, no props and no events. Inside <code>Tooltip Content</code> (<code>data-slot=&quot;tooltip-content&quot;</code>) Kbd switches to a translucent background automatically.</p>',
        ],
    ],
];
