<?php

return [
    'prose' => [
        'p1' => 'Resizable splits a container into resizable panels with draggable handles. Use it for file explorers, side inspectors, code and preview layouts or dashboards. Put panels inside Resizable Panel Group, separate them with Resizable Handle and set each Resizable Panel initial size and limits. Panels resize with pointer drag and with the keyboard when a handle is focused, and the group emits ui-resizable-change after a drag.',
    ],
    'examples' => [
        'two-panels-with-a-visible-handle' => [
            'title' => 'Two panels with a visible handle',
            'description' => 'Each panel takes default-size as a relative number and is styled with flex-grow. Add with-handle to Resizable Handle to show a small grip. The group needs a height and a width; here a fixed-height wrapper does that.',
            'note' => 'The handle has role=&quot;separator&quot; and tabindex=&quot;0&quot;. Drag it with a mouse, pen or touch, or focus it and press ArrowLeft/ArrowRight to resize by 5% (Shift for 10%).',
        ],
        'three-panels-with-size-limits' => [
            'title' => 'Three panels with size limits',
            'description' => 'Use several panels and handles in one group. min-size and max-size set percentage limits for each panel; the limits are enforced during drag and keyboard resizing. Defaults are min 10 and max 90.',
            'note' => 'Resizing one panel adjusts its neighbour so the total flexible size stays constant. Handles are optional to show: without with-handle the handle is still draggable and focusable, just without the grip indicator.',
        ],
        'vertical-orientation-and-change-event' => [
            'title' => 'Vertical orientation and change event',
            'description' => 'Set orientation=&quot;vertical&quot; on Resizable Panel Group to stack panels and use ArrowUp/ArrowDown on the handle. Listen to ui-resizable-change on an ancestor to read the current panel sizes; the event detail has a panels array of flex-grow values.',
            'note' => 'The event is emitted after a pointer drag ends, not while dragging and not for keyboard resizing. In this example the readout updates on drag end.',
        ],
    ],
    'api' => [
        'x-ui::resizable-panel-group' => [
            'description' => 'flex container for resizable panels and handles.',
            'props' => [
                'orientation' => 'horizontal or vertical. Vertical stacks panels and uses ArrowUp/ArrowDown on handles.',
                'class' => 'Merged with the root classes. Give the group or its wrapper a height/width.',
                'any attributes' => 'Passed to the root element.',
            ],
            'events' => [
                'ui-resizable-change' => 'Fires from the group after a pointer drag ends. panels contains each panel flex-grow value in order. Keyboard resizing does not emit it.',
            ],
            'slots' => [
                'default' => 'Resizable Panel and Resizable Handle elements in alternating order.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::resizable-panel</code> — flex child with <code>min-h-0 min-w-0 overflow-hidden</code>; props <code>default-size</code> (number, optional; percentage-like flex-grow value), <code>min-size</code> (number, default 10), <code>max-size</code> (number, default 90). Sizes are relative percentages of the total flex-grow, not pixels. Without <code>default-size</code> panels share space equally.</li>
        <li><code>x-ui::resizable-handle</code> — divider with <code>role=&quot;separator&quot;</code>, <code>tabindex=&quot;0&quot;</code>, <code>aria-orientation</code> (the opposite of the group orientation) and <code>aria-valuenow</code> updated during resize; prop <code>with-handle</code> (bool, default false) shows a small grip. Focus ring appears on keyboard focus. Must be a direct child of the group, between two panels.</li>
      </ul>
      <p class="mt-2">A11y and keyboard: focus a handle, then ArrowLeft/ArrowRight (horizontal) or ArrowUp/ArrowDown (vertical) resize the adjacent panels by 5% of the total; hold Shift for 10%. Home moves the handle fully toward the previous panel and End toward the next, limited by min-size/max-size. The handle has no <code>aria-valuemin</code>/<code>aria-valuemax</code> and no accessible value text; add <code>aria-label</code> on the handle when the panel contents do not make its purpose clear.</p>
      <p class="mt-2">Pointer behavior: pointerdown on the handle captures the pointer and tracks pointermove on the window until pointerup/pointercancel; resize is computed from the group size and keeps the pair total constant while applying each panel minimum and maximum. <code>select-none</code> is set on the body during drag, and listeners are removed on release or when the Alpine component is destroyed.</p>
      <p class="mt-2">Limitations: sizes are not saved or restored and there is no controlled mode; the initial <code>default-size</code> is applied on mount, and the group recalculates percents from flex-grow values (default-size values do not have to sum to 100, but the documented convention is 100). There is no collapse/expand, snap points or double-click reset. Handle <code>aria-valuenow</code> is not updated for keyboard resizing. The component is layout, not a floating panel, and is not portaled.</p>',
        ],
    ],
];
