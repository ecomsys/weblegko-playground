<?php

return [
    'prose' => [
        'p1' => 'Marker is a compact inline annotation: an icon plus one or more lines of content. These examples show location labels, status labels, process steps, richer compositions and the built-in variants. The public API is unchanged: <code>x-ui::marker</code>, <code>x-ui::marker-icon</code> and <code>x-ui::marker-content</code>.',
    ],
    'examples' => [
        'location-markers' => [
            'title' => 'Location markers',
            'description' => 'Markers for places and delivery points. Each marker keeps the icon and text aligned while the content wraps on narrow screens.',
            'note' => 'Icons use muted accent colors so the list stays readable in both themes.',
        ],
        'status-markers' => [
            'title' => 'Status markers',
            'description' => 'Markers can express a state without becoming a large badge. The icon carries the meaning and the text stays concise.',
            'note' => 'Status colors are paired with dark-mode variants.',
        ],
        'process-steps' => [
            'title' => 'Process steps',
            'description' => 'A sequence of stages can be shown as a vertical list of markers. Each marker remains small, but the order and icons make the flow clear.',
            'note' => 'Variant classes are not required here; spacing and icon choice create the sequence.',
        ],
        'rich-markers' => [
            'title' => 'Rich markers',
            'description' => 'Marker content is not limited to one short label. It can contain a title, description and small metadata rows.',
            'note' => 'Links inside Marker Content keep the component\'s underline styles.',
        ],
        'variants' => [
            'title' => 'Variants',
            'description' => 'The component also provides separator and border variants for timelines, lists and grouped annotations.',
            'note' => 'The separator variant needs text content to balance its side rules.',
        ],
    ],
    'api' => [
        'x-ui::marker' => [
            'description' => 'inline separator or status marker for conversations and annotations.',
            'props' => [
                'variant' => 'default, separator (rules on both sides) or border (bottom border).',
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Marker Icon and Marker Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::marker-icon</code> and <code>x-ui::marker-content</code> — simple wrappers; icons are sized to size-4.</li>
      </ul>
      <p class="mt-2">A11y: Marker is presentational. If it separates sections, consider an <code>hr</code> or heading instead. Links inside Marker Content are underlined. The component has no keyboard behavior.</p>
      <p class="mt-2">Limitations: separator variant uses ::before/::after flex rules and needs text content to balance. Marker is inline layout and is not portaled.</p>',
        ],
    ],
];
