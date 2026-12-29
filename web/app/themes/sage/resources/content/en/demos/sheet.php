<?php

return [
    'prose' => [
        'p1' => 'Sheet is a modal panel attached to the edge of the screen. It shares the dialog behavior: teleported content, overlay, scroll lock, focus trap, Escape and backdrop close. Choose the edge with the side prop.',
    ],
    'examples' => [
        'basic-sheet' => [
            'title' => 'Basic sheet',
            'description' => 'Put Sheet Trigger and Sheet Content inside Sheet. The default side is right. On open, focus moves into the panel; Escape, overlay click or the close button closes it; focus returns to the trigger.',
            'note' => 'The trigger has aria-haspopup=&quot;dialog&quot; and aria-expanded; the panel has role=&quot;dialog&quot;, aria-modal=&quot;true&quot;, data-side and data-state. Overlay and panel are teleported to body.',
        ],
        'all-four-sides' => [
            'title' => 'All four sides',
            'description' => 'Set side to right (default), left, top or bottom. Left and right sheets fill the height; top and bottom sheets fill the width. Each sheet has its own state and can be opened independently.',
        ],
        'sheet-without-corner-close-button' => [
            'title' => 'Sheet without corner close button',
            'description' => 'Set show-close to false on Sheet Content to hide the corner X button. The footer still has your own close controls.',
        ],
    ],
    'api' => [
        'x-ui::sheet' => [
            'description' => 'renders a side panel modal with teleported overlay and focus management.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the component\'s internal classes via Tailwind Merge.',
                'open' => 'Initial open state.',
            ],
            'slots' => [
                'default' => 'Sheet Trigger and Sheet Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::sheet-trigger</code> — opens the sheet; prop <code>disabled</code>.</li>
        <li><code>x-ui::sheet-content</code> — teleported panel; props <code>side</code> (<code>right</code> default, <code>left</code>, <code>top</code>, <code>bottom</code>) and <code>showClose</code> (default true).</li>
        <li><code>x-ui::sheet-header</code>, <code>x-ui::sheet-title</code>, <code>x-ui::sheet-description</code>, <code>x-ui::sheet-footer</code> — layout parts.</li>
        <li><code>x-ui::sheet-close</code> — button that closes the sheet.</li>
      </ul>
      <p class="mt-2">Behavior matches Dialog: body scroll lock, focus move to the first focusable element, Tab trap, Escape and backdrop close, focus restore to the trigger. Closed with <code>hide()</code>; opened with the trigger or <code>show($event)</code>. Left and right sheets are <code>w-3/4</code> up to <code>sm:max-w-sm</code>; top and bottom sheets fill the width.</p>',
        ],
    ],
];
