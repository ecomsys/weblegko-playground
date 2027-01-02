<?php

return [
    'prose' => [
        'p1' => 'Review Card is a reviews component from the <strong>Addons</strong> category. It shows one customer review with a Star Rating, verified purchase badge, author, date, text, optional images and helpful count.',
    ],
    'examples' => [
        'basic' => [
            'title' => 'Customer review',
            'description' => 'Pass <code>name</code>, <code>rating</code>, <code>title</code>, <code>date</code>, <code>verified</code>, <code>body</code> and <code>helpful</code>. The rating reuses Star Rating, and the verified label reuses Product Badge.',
            'note' => 'Without an avatar, initials are generated from the name.',
        ],
        'media' => [
            'title' => 'Avatar and review images',
            'description' => 'Set <code>avatar</code> to an image URL and pass <code>images</code> for customer photos. Images are shown as thumbnails below the review text.',
            'note' => 'Use image thumbnails for small previews; open the full images in a lightbox or gallery if needed.',
        ],
        'rating-only' => [
            'title' => 'Minimal review',
            'description' => 'The title, date, verified badge, images and helpful count are optional. A review with only a name, rating and body is valid.',
            'note' => 'Half-star ratings are rounded by Star Rating rules.',
        ],
    ],
    'api' => [
        'x-ui::review-card' => [
            'description' => 'renders one customer review with rating and optional media.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the root classes.',
                'name' => 'Reviewer name.',
                'avatar' => 'Optional avatar image URL. Initials are used when empty.',
                'rating' => 'Rating value.',
                'max' => 'Maximum rating scale.',
                'title' => 'Optional review title.',
                'date' => 'Optional date text.',
                'verified' => 'Shows the verified purchase badge.',
                'body' => 'Review text. New lines are preserved.',
                'helpful' => 'Optional helpful count.',
                'images' => 'Optional review images: URL strings or arrays with src and alt.',
                'verifiedLabel' => 'Text of the verified badge.',
                'helpfulLabel' => 'Text before the helpful count.',
            ],
            'events' => [],
            'slots' => [
                '—' => 'No slots.',
            ],
            'notes' => '<p>The component is static and has no JavaScript. It does not collect helpful votes; add an external button or event handler if voting is required.</p>',
        ],
    ],
];
