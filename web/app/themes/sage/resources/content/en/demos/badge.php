<?php

return [
    'prose' => [
        'p1' => 'Badge is a compact label for status, counts, categories and tags. It renders a <code>span</code> by default, or an <code>a</code> when you pass <code>href</code>, so a badge can also be a small link.',
    ],
    'examples' => [
        'variants' => [
            'title' => 'Variants',
            'description' => 'Six variants: default, secondary, destructive, outline, ghost and link. Use destructive for errors and warnings, secondary for neutral labels, and outline for filters.',
        ],
        'with-icons-and-status-dots' => [
            'title' => 'With icons and status dots',
            'description' => 'Add an icon before or after the text, or a small colored dot for a live status. Use data-icon to get compact padding on that side.',
            'note' => 'Badge sets every direct SVG child to <code>0.75rem</code>. Add a class such as <code>size-2</code> to a dot span to keep it small.',
        ],
        'badges-as-links' => [
            'title' => 'Badges as links',
            'description' => 'Pass href (or as=&quot;a&quot;) to render an anchor with badge styles. Hover styles then underline the link or change its background.',
            'note' => 'Weblegko UI has no <code>asChild</code>. Use <code>href</code> or <code>as=&quot;a&quot;</code> for a link badge. Add <code>target=&quot;_blank&quot;</code> and <code>rel=&quot;noopener noreferrer&quot;</code> for external links.',
        ],
        'in-cards-and-headings' => [
            'title' => 'In cards and headings',
            'description' => 'Badges work well next to a heading, in a list of items or as counters on buttons. They do not stretch: the badge keeps its content width.',
        ],
        'custom-size-and-style' => [
            'title' => 'Custom size and style',
            'description' => 'The default badge is small and compact. Override height, padding and text size with Tailwind classes when a badge is the main status of a block.',
        ],
    ],
    'api' => [
        'x-ui::badge' => [
            'description' => 'renders a span, or an anchor when href is set.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the component\'s internal classes via Tailwind Merge.',
                'variant' => 'Visual variant: default, secondary, destructive, outline, ghost, link.',
                'href' => 'Link target. Renders an anchor element.',
                'as' => 'Force the root element: a renders an anchor.',
            ],
            'slots' => [
                'default' => 'Badge text, icon or a status dot.',
            ],
            'notes' => 'Other attributes (<code>class</code>, <code>target</code>, <code>rel</code>, <code>aria-*</code>, <code>data-*</code>) are passed to the root element. Badge has no JavaScript and no events. There is no <code>asChild</code>: use <code>href</code> or <code>as=&quot;a&quot;</code> for links.',
        ],
    ],
];
