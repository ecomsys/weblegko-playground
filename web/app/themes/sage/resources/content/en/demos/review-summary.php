<?php

return [
    'prose' => [
        'p1' => 'Review Summary is a reviews component from the <strong>Addons</strong> category. It shows the average rating as a number, a Star Rating, review count and an optional recommendation share.',
    ],
    'examples' => [
        'basic' => [
            'title' => 'Average rating',
            'description' => 'Pass <code>rating</code> and <code>count</code>. The average is rounded to one decimal and shown next to the stars.',
            'note' => 'Star Rating receives the average and the full scale.',
        ],
        'recommended' => [
            'title' => 'With recommendation share',
            'description' => 'Set <code>recommended</code> to a percentage and customize <code>recommended-label</code>. The block moves to the right on larger screens.',
            'note' => 'The percentage is clamped between 0 and 100.',
        ],
        'compact' => [
            'title' => 'Without stars',
            'description' => 'Set <code>show-stars="false"</code> for a compact numeric summary. The label and count word are configurable.',
            'note' => 'Use it in a small card or next to a rating distribution.',
        ],
    ],
    'api' => [
        'x-ui::review-summary' => [
            'description' => 'renders an average rating summary with stars and optional recommendation share.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the root classes.',
                'rating' => 'Average rating value.',
                'count' => 'Number of reviews.',
                'max' => 'Maximum rating scale.',
                'label' => 'Text before the review count.',
                'countLabel' => 'Word after the review count.',
                'recommended' => 'Optional recommendation percentage.',
                'recommendedLabel' => 'Text after the recommendation percentage.',
                'showStars' => 'Shows the Star Rating next to the number.',
            ],
            'events' => [],
            'slots' => [
                '—' => 'No slots.',
            ],
            'notes' => '<p>The component is static. Review Summary has no distribution bars; use Rating Distribution for the breakdown.</p>',
        ],
    ],
];
