<?php

return [
    'prose' => [
        'p1' => 'Dialog is a modal window built from a trigger, a teleported content panel and an overlay. It closes on Escape, backdrop click or the close button, keeps focus inside the panel while open, prevents page scroll and returns focus to the trigger on close.',
    ],
    'examples' => [
        'basic-dialog' => [
            'title' => 'Basic dialog',
            'description' => 'Put Dialog Trigger and Dialog Content inside Dialog. Dialog Content moves to the body with a teleport, so it is not clipped by parent overflow. On open, focus goes to the first focusable element (or the [autofocus] element); Tab and Shift+Tab stay inside the panel; Escape and a click on the overlay close it.',
            'note' => 'The trigger has aria-haspopup=&quot;dialog&quot; and aria-expanded; the content has role=&quot;dialog&quot;, aria-modal=&quot;true&quot;, data-state open/closed and tabindex=&quot;-1&quot;. The overlay has data-state too. The default close button is controlled by show-close on Dialog Content.',
        ],
        'no-close-button-and-no-backdrop-close' => [
            'title' => 'No close button and no backdrop close',
            'description' => 'Set show-close to false on Dialog Content to remove the corner X button. Set close-on-backdrop to false on Dialog to keep the dialog open when the overlay is clicked. Escape still closes the dialog; use Dialog Close or a button with hide() to close it.',
        ],
        'wider-dialog-with-scrolling-content' => [
            'title' => 'Wider dialog with scrolling content',
            'description' => 'Add width classes to Dialog Content, for example sm:max-w-lg, to change the panel width. Put long content in a scroll container to keep the header and footer visible on small screens.',
        ],
        'custom-close-button' => [
            'title' => 'Custom close button',
            'description' => 'Use Dialog Close anywhere inside the dialog scope to render a button that calls hide(). Pass your own classes or content to match the design.',
        ],
    ],
    'api' => [
        'x-ui::dialog' => [
            'description' => 'renders a modal dialog with an overlay, a teleported content panel and focus management.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the component\'s internal classes via Tailwind Merge.',
                'open' => 'Initial open state.',
                'closeOnBackdrop' => 'Close the dialog on overlay click.',
            ],
            'slots' => [
                'default' => 'Dialog Trigger and Dialog Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::dialog-trigger</code> — opens the dialog; prop <code>disabled</code>; attribute <code>aria-expanded</code> is bound to the state.</li>
        <li><code>x-ui::dialog-content</code> — teleported panel; prop <code>showClose</code> (default true). Add width classes such as <code>sm:max-w-lg</code>.</li>
        <li><code>x-ui::dialog-header</code>, <code>x-ui::dialog-title</code>, <code>x-ui::dialog-description</code>, <code>x-ui::dialog-footer</code> — layout parts.</li>
        <li><code>x-ui::dialog-close</code> — button that closes the dialog.</li>
      </ul>
      <p class="mt-2">Behavior: on open, body scroll is locked, focus moves to <code>[autofocus]</code> or the first focusable element in the content; Tab/Shift+Tab are trapped; Escape and backdrop click close (unless <code>closeOnBackdrop</code> is false); focus returns to the previously focused element. Use <code>hide()</code> or <code>show($event)</code> in Alpine expressions to control it. Dialogs can be nested; each instance has its own state.</p>',
        ],
    ],
];
