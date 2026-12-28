<?php

return [
    'prose' => [
        'p1' => 'Sonner shows short toast notifications in a corner of the viewport. Render one Sonner container in your layout and call toast() from Alpine or any script. New toasts are added to the top of the list; each one keeps its own timer and can be closed manually.',
        'h21' => 'Concepts',
        'h31' => 'Sonner',
        'p2' => 'The component that renders the fixed notification container.',
        'h32' => 'Toast',
        'p3' => 'One notification created by toast(). It has its own timer and state.',
        'h22' => 'Usage',
        'p4' => 'Call <code>toast(message, options)</code> from Alpine expressions or plain JavaScript. Shorthand helpers set the type: <code>toast.success</code>, <code>toast.error</code>, <code>toast.warning</code>, <code>toast.info</code>, <code>toast.loading</code>.',
        'p5' => 'Options: <code>id</code> (update an existing toast), <code>description</code>, <code>type</code> or <code>variant</code>, <code>duration</code> (ms; 0 keeps it open), <code>action</code> (<code>{ label, onClick }</code>).',
        'p6' => 'Dismiss one toast with <code>toast.dismiss(id)</code>. Dismiss all with <code>toast.dismiss()</code>. Loading toasts never auto-dismiss.',
    ],
    'examples' => [
        'toast-types' => [
            'title' => 'Toast types',
            'description' => 'Each button adds one toast. Types set the icon and colour.',
            'note' => 'Click the buttons one by one to build the list. Toasts appear at the top and older ones move down.',
        ],
        'description-and-action' => [
            'title' => 'Description and action',
            'description' => 'A toast can carry a description and an action button. Set duration to 0 to keep it open until it is dismissed.',
            'note' => 'Updating a toast by id replaces its content and restarts the timer. Loading toasts never auto-dismiss.',
        ],
    ],
    'api' => [
        'x-ui::sonner' => [
            'description' => 'fixed toast container driven by the toast() helper.',
            'props' => [
                'position' => 'top-left, top-center, top-right, bottom-left, bottom-center or bottom-right.',
                'duration' => 'Default auto-dismiss time in milliseconds. 0 keeps toasts open; loading toasts never auto-dismiss.',
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'notes' => '<p class=\\"font-medium text-foreground\\">JavaScript API</p>
      <ul class=\\"mt-2 list-disc list-inside space-y-1\\">
        <li><code>toast(message, options)</code> — shows a toast and returns its id. Available globally as <code>window.toast</code> and as the Alpine magic <code>$toast</code>.</li>
        <li><code>toast.success / error / warning / info / loading(message, options)</code> — shorthand helpers that set the type and icon.</li>
        <li><code>toast.dismiss(id?)</code> — dismiss one toast by id, or all toasts when called without an argument.</li>
      </ul>
      <p class=\\"mt-2\\">Each toast is a <code>role=&quot;status&quot;</code> element with <code>aria-live=&quot;polite&quot;</code>. The container is <code>pointer-events-none fixed z-[100]</code>; individual toasts re-enable pointer events. Timers are cleared on dismiss and on component destroy.</p>
      <p class=\\"mt-2\\">Type icons: success uses Check (green), error uses CircleX (red), warning uses TriangleAlert (yellow), info uses Info (blue). Default shows no icon. Loading uses a spinner.</p>',
        ],
    ],
];
