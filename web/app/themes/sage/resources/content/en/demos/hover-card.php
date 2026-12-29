<?php

return [
    'prose' => [
        'p1' => 'Hover Card shows rich details about a link or a term without a click. It is a non-modal floating panel that opens on hover or focus. The open and close delays prevent flicker when the pointer passes over the trigger.',
    ],
    'examples' => [
        'basic-hover-card' => [
            'title' => 'Basic hover card',
            'description' => 'Put Hover Card Trigger and Hover Card Content inside Hover Card. Hover the trigger or focus it with Tab to show the card. The trigger renders an anchor when href is set (or when as=&quot;a&quot; is passed), and a button otherwise. An invisible bridge covers the gap, so the pointer can move into the card and use its links without closing it.',
            'note' => 'The content has role=&quot;dialog&quot;, data-side, data-align and data-state open/closed. Default align is center; this example sets align=&quot;start&quot; so the card stays inside the preview area on small screens.',
        ],
        'alignment' => [
            'title' => 'Alignment',
            'description' => 'Set align to start, center (default) or end on Hover Card Content to choose which edge of the trigger the card follows. For the left and right sides, align controls the vertical position instead: start, center or end.',
        ],
        'opens-above-the-trigger' => [
            'title' => 'Opens above the trigger',
            'description' => 'Set side to top to place the card above the trigger. The side prop also accepts bottom (default), left and right; for left and right, align controls the vertical position. Give the preview container enough space above the trigger so the card is not clipped.',
        ],
        'open-and-close-delays' => [
            'title' => 'Open and close delays',
            'description' => 'Set open-delay and close-delay in milliseconds on Hover Card. The defaults are 700 ms before opening and 300 ms before closing. Focus always opens the card immediately, and Escape closes it immediately.',
        ],
    ],
    'api' => [
        'x-ui::hover-card' => [
            'description' => 'renders a rich preview panel that opens on hover or focus.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the component\'s internal classes via Tailwind Merge.',
                'open' => 'Initial open state.',
                'openDelay' => 'Delay in milliseconds before the card opens on hover.',
                'closeDelay' => 'Delay in milliseconds before the card closes after the pointer leaves.',
            ],
            'slots' => [
                'default' => 'Hover Card Trigger and Hover Card Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::hover-card-trigger</code> — opens the card on hover or focus; props <code>href</code> and <code>as</code>. Renders an <code>&lt;a&gt;</code> when <code>href</code> is set or <code>as=&quot;a&quot;</code>, and <code>&lt;button type=&quot;button&quot;&gt;</code> otherwise.</li>
        <li><code>x-ui::hover-card-content</code> — floating panel; props <code>side</code> (<code>bottom</code> default, <code>top</code>, <code>left</code>, <code>right</code>) and <code>align</code> (<code>center</code> default, <code>start</code>, <code>end</code>).</li>
      </ul>
      <p class="mt-2">Behavior: pointer enter opens the card after <code>openDelay</code>; pointer leave closes it after <code>closeDelay</code>. Focus opens the card immediately, focus leaving the trigger and content closes it immediately, and Escape closes it immediately. The content has <code>role=&quot;dialog&quot;</code>, <code>data-side</code>, <code>data-align</code> and <code>data-state</code> (<code>open</code> or <code>closed</code>). It is not teleported: it is absolutely positioned inside a <code>relative inline-block</code> wrapper, so a parent with <code>overflow: hidden</code> can clip it. Use <code>show()</code>, <code>hide()</code>, <code>showNow()</code> or <code>hideNow()</code> in Alpine expressions to control it. Multiple cards on one page keep separate state.</p>',
        ],
    ],
];
