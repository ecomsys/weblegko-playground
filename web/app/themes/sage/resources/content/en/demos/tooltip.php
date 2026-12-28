<?php

return [
    'prose' => [
        'p1' => 'Tooltip shows a short hint on hover or keyboard focus. It is not modal: the content ignores pointer events, so it never blocks clicks. Use it for labels, icons and keyboard shortcuts, not for forms or buttons.',
    ],
    'examples' => [
        'basic-tooltip' => [
            'title' => 'Basic tooltip',
            'description' => 'Put Tooltip Trigger and Tooltip Content inside Tooltip. Hover the trigger or focus it with Tab to show the hint. Leave the trigger or move focus away to hide it. Press Escape while the trigger is focused to hide it too.',
            'note' => 'The content has role=&quot;tooltip&quot;, data-side and data-state open/closed. The default side is top. The content has pointer-events-none. The content is portaled to the shared portal root and positioned with fixed coordinates.',
        ],
        'tooltip-with-arrow' => [
            'title' => 'Tooltip with arrow',
            'description' => 'Set arrow on Tooltip Content to show a small pointer between the tooltip and its trigger. The arrow follows the resolved side, including after automatic flipping near the viewport edge.',
            'note' => 'arrow defaults to false. The arrow color matches the tooltip background and is a visual continuation of the bubble.',
        ],
        'four-directions' => [
            'title' => 'Four directions',
            'description' => 'Set side to top (default), bottom, left or right on Tooltip Content. Top and bottom place the tooltip centered above or below the trigger; left and right place it centered beside the trigger. The arrow follows the side.',
        ],
        'offset' => [
            'title' => 'Offset',
            'description' => 'Set offset on Tooltip Content to change the distance between the trigger and the tooltip tip in pixels. Hover or focus the trigger to open the tooltip, then click it to cycle offset 0 → 4 → 8 → 12 → 16.',
            'note' => 'offset defaults to 6. Works with and without arrow. With an arrow the distance is measured to the arrow tip; without an arrow it is measured to the bubble edge.',
        ],
    ],
    'api' => [
        'x-ui::tooltip' => [
            'description' => 'renders a short hint on hover or keyboard focus.',
            'props' => [
                'open' => 'Root Tooltip: initial open state.',
                'side' => 'Tooltip Content: preferred placement. One of top, bottom, left, right.',
                'align' => 'Tooltip Content: alignment along the cross axis. One of center, start, end.',
                'offset' => 'Tooltip Content: distance in pixels between the trigger and the tooltip tip.',
                'arrow' => 'Tooltip Content: show a small arrow that points at the trigger.',
                'class' => 'Any component: Tailwind utilities merged through Tailwind Merge.',
                'any attributes' => 'Passed to the root element of the component.',
            ],
            'slots' => [
                'default' => 'Tooltip Trigger and Tooltip Content.',
            ],
            'notes' => '<p>Markup: root <code>div</code> with <code>data-slot=&quot;tooltip&quot;</code> and <code>x-data=&quot;uiTooltip({open})&quot;</code>. Trigger is a <code>button</code> with <code>data-slot=&quot;tooltip-trigger&quot;</code>. Content is a portaled <code>div</code> with <code>role=&quot;tooltip&quot;</code>, <code>data-slot=&quot;tooltip-content&quot;</code>, <code>data-side</code>, <code>data-align</code>, <code>data-offset</code> and <code>data-state</code>.</p>
      <p class="mt-2">Behavior: the trigger calls <code>show()</code> on <code>mouseenter</code> and <code>focus</code>, and <code>hide()</code> on <code>mouseleave</code> and <code>blur</code>. Escape hides the tooltip while the trigger is focused. The content has <code>pointer-events-none</code> and is positioned with fixed coordinates that follow the trigger on scroll and resize. It closes when the trigger leaves the viewport. Multiple tooltips keep separate state.</p>
      <p class="mt-2">Placement: <code>side</code> is the preferred side. Floating UI flips it when there is not enough room near the viewport edge and clamps the bubble inside the viewport. <code>align</code> sets start, center or end alignment. <code>offset</code> is measured in pixels along the resolved side and works with and without <code>arrow</code>. With an arrow the offset is measured to the arrow tip; the arrow stays attached to the bubble.</p>
      <p class="mt-2">Accessibility: triggers are focusable buttons; add <code>aria-label</code> for icon-only triggers. The content is marked <code>role=&quot;tooltip&quot;</code>. Inside Tooltip Content, <code>x-ui::kbd</code> switches to light text on the dark bubble.</p>',
        ],
    ],
];
