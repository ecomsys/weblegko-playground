<?php

return [
    'prose' => [
        'p1' => 'Star Rating is a display-only rating component from the <strong>Addons</strong> category. It renders full, half and empty stars for a numeric value, with an optional numeric value and review count. For user input use Rating Input.',
    ],
    'examples' => [
        'basic-rating' => [
            'title' => 'Basic rating',
            'description' => 'Pass a numeric <code>value</code> from 0 to <code>max</code>. Set <code>show-value</code> to show the number and <code>count</code> to show the review count.',
            'note' => 'The component has <code>role=&quot;img&quot;</code> and an accessible label such as «Rated 4.5 out of 5». Screen readers read the label, not the individual stars.',
        ],
        'sizes' => [
            'title' => 'Sizes',
            'description' => 'Three sizes are available: <code>sm</code>, <code>default</code> and <code>lg</code>. The numeric value and count follow the star size.',
            'note' => 'Use <code>sm</code> inside compact cards and <code>lg</code> on product pages or in summaries.',
        ],
        'values' => [
            'title' => 'Full, half and empty stars',
            'description' => 'Half stars are enabled by default. Values at 0.75 and above round to a full star, values at 0.25 and above to a half star. Set <code>allow-half=&quot;false&quot;</code> to use full stars only.',
            'note' => 'The displayed value is not rounded: <code>show-value</code> shows the original number.',
        ],
        'custom-label' => [
            'title' => 'Custom accessible label',
            'description' => 'Use <code>label</code> to set the prefix of the accessible label, for example «Average customer rating».',
            'note' => 'The final label is the prefix followed by the value and the maximum, for example «Average customer rating 4.2 / 5».',
        ],
    ],
    'api' => [
        'x-ui::star-rating' => [
            'description' => 'renders a read-only star rating with an accessible label.',
            'props' => [
                'value' => 'Rating value from 0 to max. Fractions produce half stars when allowHalf is true.',
                'max' => 'Maximum number of stars (1–10).',
                'size' => 'Star size: sm, default or lg.',
                'showValue' => 'Shows the numeric value next to the stars.',
                'count' => 'Optional review count shown in parentheses.',
                'allowHalf' => 'Allows half stars. When false only full and empty stars are used.',
                'label' => 'Custom prefix for the accessible label.',
                'class' => 'Custom Tailwind classes merged with the root classes.',
            ],
            'events' => [],
            'slots' => [
                '—' => 'No slots. Use props only.',
            ],
            'notes' => '<p>The filled stars use an amber accent and empty stars use the muted foreground token. The component is static and needs no JavaScript.</p>',
        ],
    ],
];
