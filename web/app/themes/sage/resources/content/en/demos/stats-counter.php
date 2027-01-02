<?php

return [
    'prose' => [
        'p1' => 'Stats Counter animates a number when it enters the viewport. Use it for metrics, KPIs, download counts and achievements. The component supports prefix/suffix, decimals, alignment, sizes, icons, descriptions and horizontal layout.',
    ],
    'examples' => [
        'basic' => [
            'title' => 'Basic usage',
            'description' => 'Animate a number with a label and suffix.',
            'note' => 'The animation starts when the component scrolls into view.',
        ],
        'alignment' => [
            'title' => 'Alignment',
            'description' => 'Align content to the left, center or right.',
            'note' => 'Alignment affects both the number and the label.',
        ],
        'sizes' => [
            'title' => 'Number sizes',
            'description' => 'Choose sm, default, lg or xl for the main value.',
            'note' => 'Label and description sizes can be set independently.',
        ],
        'icons' => [
            'title' => 'With icons',
            'description' => 'Add an icon to reinforce the metric.',
            'note' => 'Icons use the lucide set and inherit muted colour.',
        ],
        'spacing' => [
            'title' => 'Spacing and density',
            'description' => 'Adjust the gap between value and label.',
            'note' => 'Use sm for compact layouts and lg for airy ones.',
        ],
        'horizontal' => [
            'title' => 'Horizontal layout',
            'description' => 'Place the value and label side by side.',
            'note' => 'Useful in toolbars and inline metrics.',
        ],
        'details' => [
            'title' => 'Label and description',
            'description' => 'Add a secondary description under the label.',
            'note' => 'Decimals and suffix are supported.',
        ],
        'grid' => [
            'title' => 'Grid of counters',
            'description' => 'Combine several counters with different settings.',
            'note' => 'Each counter animates independently.',
        ],
    ],
    'api' => [
        'x-ui::stats-counter' => [
            'description' => 'animated numeric counter with label and optional icon.',
            'props' => [
                'value' => 'Target number to animate to. Default: 0.',
                'label' => 'Primary label under the number. Default: empty.',
                'description' => 'Secondary description. Default: empty.',
                'prefix' => 'Text before the number. Default: empty.',
                'suffix' => 'Text after the number. Default: empty.',
                'decimals' => 'Decimal places. Default: 0.',
                'duration' => 'Animation duration in ms. Default: 1200.',
                'animated' => 'Enable animation. Default: true.',
                'size' => 'Number size: sm, default, lg, xl. Default: default.',
                'align' => 'Alignment: left, center, right. Default: left.',
                'layout' => 'Layout: vertical or horizontal. Default: vertical.',
                'icon' => 'Lucide icon name. Default: null.',
                'iconSize' => 'Icon size: sm, default, lg, xl. Default: default.',
                'spacing' => 'Spacing: sm, default, lg. Default: default.',
                'labelSize' => 'Label size: sm, default, lg. Default: default.',
                'descriptionSize' => 'Description size: sm, default, lg. Default: default.',
                'valueClass' => 'Additional classes for the number.',
                'labelClass' => 'Additional classes for the label.',
                'descriptionClass' => 'Additional classes for the description.',
                'iconClass' => 'Additional classes for the icon.',
                'class' => 'Additional classes for the container.',
            ],
            'events' => [
                'ui-stats-complete' => 'Dispatched when animation completes. Payload: { value }.',
            ],
            'slots' => [
                ['—'],
            ],
            'notes' => '<p>The root element has <code>data-slot="stats-counter"</code> and <code>x-data="uiStatsCounter(...)"</code>. The number uses tabular-nums via font-bold tracking-tight. Animation uses IntersectionObserver and respects prefers-reduced-motion.</p>
      <p class="mt-2">When animated is false or reduced motion is preferred, the final value renders immediately. The component dispatches <code>ui-stats-complete</code> once after the animation finishes.</p>',
        ],
    ],
];
