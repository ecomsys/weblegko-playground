<?php

return [
    'prose' => [
        'p1' => 'Drawer is a modal panel that slides in from an edge of the screen. It behaves like a dialog (teleported content, overlay, scroll lock, focus trap, Escape and backdrop close) and adds a drag handle for touch and mouse dismissal.',
    ],
    'examples' => [
        'basic-drawer' => [
            'title' => 'Basic drawer',
            'description' => 'Put Drawer Trigger and Drawer Content inside Drawer. The default direction is bottom, so the panel slides up from the bottom edge. On open, focus moves into the panel; Escape, overlay click and the close button close it; focus returns to the trigger.',
            'note' => 'The trigger has aria-haspopup=&quot;dialog&quot; and aria-expanded; the panel has role=&quot;dialog&quot;, aria-modal=&quot;true&quot;, data-vaul-drawer-direction and data-state. The handle is rendered by default and supports pointer drag.',
        ],
        'all-four-directions' => [
            'title' => 'All four directions',
            'description' => 'Set direction to top, right, bottom or left on Drawer Content. Left and right drawers fill the height; top and bottom drawers fill the width. Each drawer has its own state and can be opened independently.',
        ],
        'drawer-without-handle' => [
            'title' => 'Drawer without handle',
            'description' => 'Set handle to false on Drawer Content to hide the drag handle. The drawer still closes on Escape, backdrop click and the close button; use this for forms where dragging should not dismiss it.',
        ],
    ],
    'api' => [
        'x-ui::drawer' => [
            'description' => 'renders a modal drawer that slides in from an edge of the screen.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the component\'s internal classes via Tailwind Merge.',
                'open' => 'Initial open state.',
            ],
            'slots' => [
                'default' => 'Drawer Trigger and Drawer Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::drawer-trigger</code> — opens the drawer; prop <code>disabled</code>; attribute <code>aria-expanded</code> is bound to the state.</li>
        <li><code>x-ui::drawer-content</code> — teleported panel; props <code>direction</code> (<code>bottom</code> default, <code>top</code>, <code>left</code>, <code>right</code>) and <code>handle</code> (default true).</li>
        <li><code>x-ui::drawer-header</code>, <code>x-ui::drawer-title</code>, <code>x-ui::drawer-description</code>, <code>x-ui::drawer-footer</code> — layout parts.</li>
        <li><code>x-ui::drawer-close</code> — button that closes the drawer.</li>
      </ul>
      <p class="mt-2">Behavior matches Dialog: body scroll lock, focus move to the first focusable element, Tab trap, Escape and backdrop close, focus restore to the trigger. The handle supports pointer drag to dismiss when the dragged distance exceeds a threshold. Use <code>hide()</code> in Alpine expressions to close it from your own code. Top and bottom drawers fill the width; left and right drawers fill the height and are <code>w-3/4</code> up to <code>sm:max-w-sm</code>.</p>',
        ],
    ],
];
