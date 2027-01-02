<?php

return [
    'prose' => [
        'p1' => 'Stock Indicator is a commerce component from the <strong>Addons</strong> category. It shows product availability as a colored dot and label. It has no WooCommerce dependency and can be used with any product data source.',
    ],
    'examples' => [
        'statuses' => [
            'title' => 'Statuses',
            'description' => 'Five statuses are available: <code>in-stock</code>, <code>low-stock</code>, <code>out-of-stock</code>, <code>preorder</code> and <code>backorder</code>. Each status has its own color and accessible label.',
            'note' => 'The root element uses <code>role="status"</code> and <code>data-status</code>. The low-stock dot pulses and respects <code>prefers-reduced-motion</code>.',
        ],
        'quantity-auto' => [
            'title' => 'Quantity and automatic status',
            'description' => 'Pass <code>quantity</code> to resolve the status automatically: zero becomes out of stock, and a value at or below <code>lowThreshold</code> becomes low stock. Set <code>show-quantity="true"</code> to include the number in the label.',
            'note' => 'With an explicit <code>low-stock</code> status and quantity, the label reads “Only N left”.',
        ],
        'sizes-custom' => [
            'title' => 'Sizes and custom labels',
            'description' => 'Use <code>size="sm"</code>, <code>default</code> or <code>lg</code>. A custom <code>label</code> replaces the default text while the color and dot follow the status.',
            'note' => 'Pass <code>label="Sold out"</code> for storefront-specific wording.',
        ],
    ],
    'api' => [
        'x-ui::stock-indicator' => [
            'description' => 'renders product availability as a colored dot and label.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the root classes.',
                'status' => 'Availability status: in-stock, low-stock, out-of-stock, preorder or backorder.',
                'quantity' => 'Optional stock quantity. With in-stock, it can resolve to low-stock or out-of-stock automatically.',
                'lowThreshold' => 'Quantity threshold used when the status is in-stock and quantity is set.',
                'showQuantity' => 'Shows the quantity in the label for in-stock and low-stock states.',
                'label' => 'Custom label text that replaces the default status text.',
                'size' => 'Visual size: sm, default or lg.',
            ],
            'events' => [],
            'slots' => [
                '—' => 'No slots. All content is configured through props.',
            ],
            'notes' => '<p>The component is static and needs no JavaScript. For later WooCommerce integration, pass stock status and quantity from your product data.</p>',
        ],
    ],
];
