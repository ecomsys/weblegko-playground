<?php

return [
    'prose' => [
        'p1' => 'Attachment is a presentational component for one file or media item. It renders the icon or preview, title, description and action buttons. It does not store, upload, validate or delete files. The application owns the file list, state and business logic.',
        'h21' => 'Usage guide',
        'p2' => '<strong class="text-foreground">Purpose:</strong> Attachment displays one file or media item and its available actions. It does not upload, validate, store or delete files.',
        'p3' => '<strong class="text-foreground">Composition:</strong> use <code>x-ui::attachment</code> as the root, <code>x-ui::attachment-media</code> for the icon or preview, <code>x-ui::attachment-content</code> with <code>x-ui::attachment-title</code> and <code>x-ui::attachment-description</code>, and <code>x-ui::attachment-actions</code> with <code>x-ui::attachment-action</code> buttons or links.',
        'p4' => '<strong class="text-foreground">File selection:</strong> <code>x-ui::attachment-trigger</code> is an overlay for opening a preview. It is not a file picker. Use a normal button and a hidden <code>input type="file"</code>, then update your own state.',
        'p5' => '<strong class="text-foreground">Removal:</strong> the cross button is a real button, but removal is application logic. Update the parent state on <code>@click</code>, or submit a form. The component never removes itself.',
        'p6' => '<strong class="text-foreground">State:</strong> <code>idle</code>, <code>uploading</code>, <code>processing</code>, <code>error</code> and <code>done</code> only affect presentation. Progress values, retry logic and server responses are application concerns.',
    ],
    'examples' => [
        'basic-attachment' => [
            'title' => 'Basic attachment',
            'description' => 'The smallest useful composition: media, content and optional description.',
            'note' => 'AttachmentAction is a Button. Any click handler, form, link or server action is supplied by the application.',
        ],
        'states-and-sizes' => [
            'title' => 'States and sizes',
            'description' => 'State changes the border, media treatment and spinner. Size changes padding, text size and media dimensions.',
            'note' => 'Use state values idle, uploading, processing, error or done.',
        ],
        'interactive-upload' => [
            'title' => 'Interactive upload',
            'description' => 'A client-side demo of choosing files, rendering them, tracking upload and processing states, retrying after an error, and removing files. The component only renders rows; the Alpine state owns the file list.',
            'note' => 'The hidden input is reset after every selection, so the same file can be chosen again. Empty selections are ignored. States are simulated locally; there is no server.',
        ],
        'file-types' => [
            'title' => 'File types',
            'description' => 'Use different icons for different file kinds. The media slot can contain any Blade content, including an image.',
            'note' => 'Vertical orientation is useful for image previews.',
        ],
        'attachment-group' => [
            'title' => 'Attachment group',
            'description' => 'AttachmentGroup is a horizontal scroll container for several attachments. It adds spacing and free horizontal scrolling.',
            'note' => 'The group does not manage state. It only provides layout.',
        ],
        'attachment-group-long-list' => [
            'title' => 'Attachment group — long list',
            'description' => 'A long horizontal strip of attachments. Drag with the mouse to scroll freely; release to let it glide by inertia. Trackpad and Shift + wheel also scroll. Each row can be removed; the empty state can restore the demo list.',
            'note' => 'Drag starts only after a small movement, so clicks on attachments and their buttons still work. On touch devices the browser handles scrolling natively.',
        ],
        'actions-and-trigger' => [
            'title' => 'Actions and trigger',
            'description' => 'Actions are application-controlled buttons or links. The trigger is an absolutely positioned overlay, usually for opening a preview. The preview below uses the existing Dialog component.',
            'note' => 'AttachmentAction extends Button. Open, download, remove and retry behaviour are supplied by the application. The example keeps them as local demo actions only.',
        ],
    ],
    'api' => [
        'x-ui::attachment' => [
            'description' => 'file or media attachment row with states, sizes and orientations.',
            'props' => [
                'state' => 'idle, uploading, processing, error or done. Changes presentation only.',
                'size' => 'default, sm or xs.',
                'orientation' => 'horizontal or vertical.',
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Attachment Media, Content, Actions, Action and Trigger.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::attachment-media</code> — prop <code>variant</code>: icon (default) or image. Image variant fades in on done/idle and crops images.</li>
        <li><code>x-ui::attachment-content</code>, <code>x-ui::attachment-title</code>, <code>x-ui::attachment-description</code> — text layout; title wraps and description truncates.</li>
        <li><code>x-ui::attachment-actions</code> — action cluster. <code>x-ui::attachment-action</code> extends Button with ghost/icon-xs defaults and data-slot attachment-action.</li>
        <li><code>x-ui::attachment-trigger</code> — prop <code>href</code> or <code>as</code>; renders a button or anchor with an absolutely positioned overlay.</li>
        <li><code>x-ui::attachment-group</code> — horizontal scroll container with spacing and free scrolling. It does not manage files.</li>
      </ul>
      <p class="mt-2">A11y: Attachment has no fixed role. Provide aria-label on Attachment Action buttons, especially icon-only buttons. State changes are visual; announce uploads with a live region if needed. The root is focusable only through its buttons and trigger.</p>
      <p class="mt-2">Limitations: no progress value, retry logic, file input handling or removal logic. These are application concerns. Vertical orientation fixes width to w-24/w-30. Attachment is inline layout and is not portaled.</p>',
        ],
    ],
];
