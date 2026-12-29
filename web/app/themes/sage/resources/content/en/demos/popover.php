<?php

return [
    'prose' => [
        'p1' => 'Popover is a non-modal floating panel anchored to a trigger. It opens on trigger click and closes on a click outside or on Escape. Unlike Dialog, it does not lock the page scroll and does not trap focus, so the rest of the page stays usable while it is open.',
    ],
    'examples' => [
        'basic-popover' => [
            'title' => 'Basic popover',
            'description' => 'Put Popover Trigger and Popover Content inside Popover. The content is placed in a relative wrapper next to the trigger, so keep it inside a container with enough space. Click the trigger to toggle the panel, click outside or press Escape to close it.',
            'note' => 'The trigger has aria-haspopup=&quot;dialog&quot; and aria-expanded; the content has role=&quot;dialog&quot;, data-side, data-align and data-state open/closed. On Escape focus returns to the trigger.',
        ],
        'alignment' => [
            'title' => 'Alignment',
            'description' => 'Set align to start (default), center or end on Popover Content to choose which edge of the trigger the panel follows. For the left and right sides, align controls the vertical position instead: start, center or end.',
        ],
        'opens-above-the-trigger' => [
            'title' => 'Opens above the trigger',
            'description' => 'Set side to top to place the panel above the trigger. The side prop also accepts bottom (default), left and right; for left and right, align controls the vertical position. Give the preview container enough space above the trigger so the panel is not clipped.',
        ],
        'disabled-trigger' => [
            'title' => 'Disabled trigger',
            'description' => 'Set disabled on Popover Trigger to block opening. The trigger gets the disabled attribute and cannot toggle the panel.',
        ],
    ],
    'api' => [
        'x-ui::popover' => [
            'description' => 'renders a non-modal floating panel anchored to its trigger.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the component\'s internal classes via Tailwind Merge.',
                'open' => 'Initial open state.',
            ],
            'slots' => [
                'default' => 'Popover Trigger and Popover Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::popover-trigger</code> — button that toggles the panel; prop <code>disabled</code>; gets <code>aria-haspopup=&quot;dialog&quot;</code> and <code>aria-expanded</code>.</li>
        <li><code>x-ui::popover-content</code> — anchored panel; props <code>side</code> (<code>bottom</code> default, <code>top</code>, <code>left</code>, <code>right</code>) and <code>align</code> (<code>start</code> default, <code>center</code>, <code>end</code>). Add width classes to change the default <code>w-72</code>.</li>
        <li><code>x-ui::popover-header</code>, <code>x-ui::popover-title</code>, <code>x-ui::popover-description</code> — layout parts.</li>
      </ul>
      <p class="mt-2">Behavior: the trigger calls <code>toggle()</code>; a click outside the popover closes it; Escape closes it and returns focus to the trigger. The panel has <code>role=&quot;dialog&quot;</code>, <code>data-side</code>, <code>data-align</code> and <code>data-state</code> (<code>open</code> or <code>closed</code>). The content is not teleported: it is absolutely positioned inside a <code>relative inline-block</code> wrapper, so a parent with <code>overflow: hidden</code> can clip it. Use <code>show()</code>, <code>hide()</code> or <code>toggle()</code> in Alpine expressions to control it. Multiple popovers on one page keep separate state.</p>',
        ],
    ],
];
