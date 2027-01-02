<?php

return [
    'prose' => [
        'p1' => 'Product Badge is a product status label from the <strong>Addons</strong> category. It covers New, Bestseller, Sale, Featured and Out of stock states, supports custom labels, variants and icons, and does not depend on WooCommerce objects.',
    ],
    'examples' => [
        'statuses' => [
            'title' => 'Statuses',
            'description' => 'Each status maps to a default label, a color variant and an icon. Set the <code>status</code> prop to one of: <code>new</code>, <code>bestseller</code>, <code>sale</code>, <code>featured</code>, <code>out-of-stock</code>.',
            'note' => 'Status colors use design tokens and soft accent surfaces that work in light and dark themes.',
        ],
        'sizes' => [
            'title' => 'Sizes',
            'description' => 'Three sizes are available: <code>sm</code>, <code>default</code> and <code>lg</code>.',
            'note' => 'The icon scales with the badge size.',
        ],
        'custom' => [
            'title' => 'Custom labels',
            'description' => 'Use <code>status=&quot;custom&quot;</code> with <code>label</code> for your own text. Set <code>variant</code> and <code>icon</code> to change the color and icon.',
            'note' => 'Available variants: default, secondary, outline, destructive, info, warning, featured, success and muted. Icons are Lucide names.',
        ],
        'override' => [
            'title' => 'Overriding status defaults',
            'description' => 'Every status default can be overridden: set <code>label</code>, <code>variant</code> or <code>icon</code> on its own.',
            'note' => 'For example, a sale badge can show the exact discount text, and a featured badge can use a neutral primary variant.',
        ],
    ],
    'api' => [
        'x-ui::product-badge' => [
            'description' => 'renders a product status badge with optional icon.',
            'props' => [
                'status' => 'Built-in status: new, bestseller, sale, featured, out-of-stock or custom.',
                'label' => 'Custom badge text. Overrides the status label.',
                'variant' => 'Color variant. Overrides the status variant.',
                'icon' => 'Lucide icon name. Overrides the status icon; pass an empty string to hide the icon.',
                'size' => 'Badge size: sm, default or lg.',
                'class' => 'Custom Tailwind classes merged with the badge classes.',
            ],
            'events' => [],
            'slots' => [
                '—' => 'No slots. The label is set through the label prop.',
            ],
            'notes' => '<p>The component is static and needs no JavaScript. It does not read product data; pass the status and label explicitly, which keeps it independent from WooCommerce.</p>',
        ],
    ],
];
