<?php

return [
    'prose' => [
        'p1' => 'Price Display is a universal price component from the <strong>Addons</strong> category. It shows the current price, an optional original price, a discount label, a suffix and tax information. Formatting is configurable through the currency code and locale and has no WooCommerce dependency.',
    ],
    'examples' => [
        'basic-price' => [
            'title' => 'Basic price',
            'description' => 'Pass <code>price</code> and an optional <code>original</code> price. When the original price is higher, it is shown struck through and the discount percentage is calculated automatically.',
            'note' => 'Amounts are formatted with <code>NumberFormatter</code> using the <code>currency</code> code and <code>locale</code>. Without intl the component falls back to a simple currency prefix.',
        ],
        'variants' => [
            'title' => 'Variants',
            'description' => 'The <code>default</code> variant stacks nothing but wraps the row. <code>compact</code> and <code>inline</code> place the prices and labels on one line. The suffix and tax text are optional.',
            'note' => 'Labels keep their alignment regardless of the variant. The tax line stays below the price row.',
        ],
        'sizes' => [
            'title' => 'Sizes',
            'description' => 'Three sizes are available: <code>sm</code>, <code>default</code> and <code>lg</code>. The original price, suffix and discount follow the price size.',
            'note' => 'Use <code>lg</code> on a product page and <code>sm</code> inside cards or lists.',
        ],
        'localized' => [
            'title' => 'Currency and locale',
            'description' => 'Set <code>currency</code> to an ISO 4217 code and <code>locale</code> to a locale such as <code>de_DE</code>, <code>ru_RU</code> or <code>ja_JP</code>. Decimal separators, grouping and currency position follow the locale.',
            'note' => 'The output is not tied to one currency. Use an underscore or hyphen in the locale code.',
        ],
        'suffix-tax' => [
            'title' => 'Suffix, tax and discount label',
            'description' => '<code>suffix</code> is placed after the price, for example «/ month». <code>tax</code> adds a muted note below. <code>discount-label</code> replaces the calculated percentage. Set <code>show-discount=&quot;false&quot;</code> to hide the discount badge.',
            'note' => 'When the original price is equal to or lower than the current price, the original price and discount are not shown.',
        ],
    ],
    'api' => [
        'x-ui::price-display' => [
            'description' => 'renders a formatted price with optional original price, discount, suffix and tax.',
            'props' => [
                'price' => 'Current price amount. Accepts numbers and numeric strings.',
                'original' => 'Optional original price. Shown struck through when it is higher than price.',
                'currency' => 'ISO 4217 currency code, for example USD, EUR or RUB.',
                'locale' => 'Locale used for number formatting, for example en_US or de_DE.',
                'suffix' => 'Text shown after the price, for example «/ month».',
                'tax' => 'Optional tax note shown below the price row.',
                'showDiscount' => 'Shows the discount badge when an original price is set.',
                'discountLabel' => 'Custom discount text that replaces the calculated percentage.',
                'variant' => 'Layout variant: default, compact or inline.',
                'size' => 'Price size: sm, default or lg.',
                'class' => 'Custom Tailwind classes merged with the root classes.',
            ],
            'events' => [],
            'slots' => [
                '—' => 'No slots. All content is configured through props.',
            ],
            'notes' => '<p>The component is static and needs no JavaScript. It does not read or store currency settings by itself; pass the currency code and locale explicitly for predictable output.</p>',
        ],
    ],
];
