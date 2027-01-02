<?php

return [
    'prose' => [
        'p1' => 'Product Comparison is a commerce table from the <strong>Addons</strong> category. It compares selected products by price, rating, availability and custom specs. Columns can be removed, and differing values are highlighted.',
    ],
    'examples' => [
        'basic' => [
            'title' => 'Compare three products',
            'description' => 'Pass <code>products</code> with price, rating, stock and an <code>attributes</code> map, plus <code>specs</code> with keys and labels. Rows use Price Display, Star Rating and Stock Indicator. A remove button hides the column and dispatches <code>ui-comparison-remove</code>.',
            'note' => 'Cells with different values get <code>data-differs="true"</code> and a subtle background.',
        ],
        'no-highlight' => [
            'title' => 'Fixed columns and labels',
            'description' => 'Set <code>removable="false"</code> to hide remove buttons and <code>highlight-differences="false"</code> to disable difference highlighting. Labels for price, rating and stock are configurable.',
            'note' => 'When every product is removed, an empty message replaces the table.',
        ],
        'empty' => [
            'title' => 'Empty state',
            'description' => 'With an empty <code>products</code> array, the component shows <code>empty-label</code>.',
            'note' => 'Use it when the comparison list is cleared on the client.',
        ],
    ],
    'api' => [
        'x-ui::product-comparison' => [
            'description' => 'renders a comparison table for selected products.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the root classes.',
                'products' => 'Products to compare. Each item may contain id, title, url, image, description, price, original, currency, locale, rating, reviewCount, stock, stockQuantity and attributes.',
                'specs' => 'Custom rows: arrays with key and label, or key strings.',
                'label' => 'Accessible label for the table.',
                'removable' => 'Shows a remove button for each product column.',
                'highlightDifferences' => 'Highlights cells where products differ.',
                'emptyLabel' => 'Message shown without products.',
                'priceLabel' => 'Label for the price row.',
                'ratingLabel' => 'Label for the rating row.',
                'stockLabel' => 'Label for the availability row.',
                'removeLabel' => 'Accessible label for remove buttons.',
                'productLabel' => 'Screen-reader label for the first column.',
                'imageLabel' => 'Reserved label for image columns.',
            ],
            'events' => [
                'ui-comparison-remove' => 'Dispatched when a product column is removed. Detail: { index, id, remaining }. Bubbles.',
                'ui-comparison-change' => 'Dispatched after removal. Detail: { removed, remaining }. Bubbles.',
            ],
            'slots' => [
                '—' => 'No slots. Products and specs are passed through props.',
            ],
            'notes' => '<p>The table scrolls horizontally on small screens with a sticky first column. Difference highlighting is calculated on the initial product list.</p>',
        ],
    ],
];
