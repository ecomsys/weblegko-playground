<?php

return [
    'prose' => [
        'p1' => 'Timeline displays a sequence of events in chronological order. Use it for order history, project milestones, audit logs, release notes and activity feeds. Each item can have a date, title, description, status colour and icon. The component renders a vertical list by default and also supports a horizontal layout.',
    ],
    'examples' => [
        'order-history' => [
            'title' => 'Order history',
            'description' => 'Show the steps of an order from placement to delivery, with dates and statuses.',
            'note' => 'Use status colours to show completed, in-progress and upcoming steps. Icons make each step easy to scan.',
        ],
        'project-history' => [
            'title' => 'Project history',
            'description' => 'Present project milestones with dates and descriptions.',
            'note' => 'Mark completed work as success, active work as warning and planned work as muted.',
        ],
        'chronology' => [
            'title' => 'Chronology of events',
            'description' => 'List events with date and time for an audit or activity log.',
            'note' => 'Keep descriptions short. The component renders only the data you provide, so labels and formatting are under your control.',
        ],
        'horizontal' => [
            'title' => 'Horizontal timeline',
            'description' => 'Use the horizontal orientation for roadmaps or quarterly plans.',
            'note' => 'The container scrolls horizontally when needed. Keep item descriptions short to avoid tall cards.',
        ],
        'compact' => [
            'title' => 'Compact timeline',
            'description' => 'Use the small size for short events without dates.',
            'note' => 'Set size to sm and omit dates and descriptions for a dense list.',
        ],
        'markers' => [
            'title' => 'Markers and statuses',
            'description' => 'Compare the available marker styles and status colours.',
            'note' => 'Supported statuses: default, success, warning, destructive and muted. Provide an icon name to replace the dot.',
        ],
        'future-past' => [
            'title' => 'Past and future events',
            'description' => 'Mix completed, active and upcoming events in one timeline.',
            'note' => 'The component does not compute dates; assign statuses in your application logic.',
        ],
    ],
    'api' => [
        'x-ui::timeline' => [
            'description' => 'chronological list of events with markers and connectors.',
            'props' => [
                'items' => 'Array of items. Each item may contain title, description, date, icon and status. Default: [].',
                'orientation' => 'Layout direction: vertical or horizontal. Default: vertical.',
                'size' => 'Marker size: sm, default or lg. Default: default.',
                'class' => 'Additional classes merged with Tailwind Merge.',
            ],
            'events' => [],
            'slots' => [
                ['—'],
            ],
            'notes' => '<p>Each item renders a marker, optional date, title and optional description. Statuses map to colours: default (primary), success, warning, destructive, muted. An icon name replaces the default dot. Connectors are drawn between items and omitted after the last item.</p>
      <p class="mt-2">The root element has <code>data-slot="timeline"</code> and <code>role="list"</code>. Each item has <code>data-slot="timeline-item"</code> and <code>role="listitem"</code>. The component is server-rendered and has no JavaScript.</p>
      <p class="mt-2">Items are plain arrays, so you can build them in PHP or pass them from a controller. Empty arrays render an empty container. Long descriptions wrap normally; constrain the container width for better readability.</p>',
        ],
    ],
];
