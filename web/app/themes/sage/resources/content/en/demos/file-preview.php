<?php

return [
    'prose' => [
        'p1' => 'File Preview is a media component from the <strong>Addons</strong> category. It renders uploaded files in a list or grid with type icons, formatted sizes and remove buttons.',
    ],
    'examples' => [
        'list' => [
            'title' => 'File list',
            'description' => 'Pass an array of files with <code>name</code>, optional <code>type</code>, <code>size</code> in bytes, <code>url</code> and <code>thumbnail</code>. The component maps types to icons, formats sizes and dispatches <code>ui-file-remove</code>.',
            'note' => 'Image files use the URL or thumbnail as a preview; other files use an icon.',
        ],
        'grid' => [
            'title' => 'Grid layout',
            'description' => 'Set <code>layout="grid"</code> for cards with a larger thumbnail area and responsive columns.',
            'note' => 'Use <code>show-size="false"</code> or <code>show-type="false"</code> to hide metadata.',
        ],
        'empty' => [
            'title' => 'Empty state',
            'description' => 'With an empty <code>files</code> array, the component shows <code>empty-label</code>.',
            'note' => 'When all items are removed in the browser, the same empty message appears.',
        ],
    ],
    'api' => [
        'x-ui::file-preview' => [
            'description' => 'renders uploaded files as a list or grid with previews and removal.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the root classes.',
                'files' => 'Files: arrays with name, type, size, url and thumbnail. URL strings are accepted too.',
                'removable' => 'Shows a remove button for each file.',
                'layout' => 'Layout: list or grid.',
                'showSize' => 'Shows formatted file sizes.',
                'showType' => 'Shows file type labels.',
                'title' => 'Optional heading.',
                'emptyLabel' => 'Message shown without files.',
                'removeLabel' => 'Accessible label prefix for remove buttons.',
                'disabled' => 'Disables remove buttons.',
            ],
            'events' => [
                'ui-file-remove' => 'Dispatched when a file is removed. Detail: { index, file, remaining }. Bubbles.',
            ],
            'slots' => [
                '—' => 'No slots.',
            ],
            'notes' => '<p>The component does not upload files. It shows already uploaded files or files selected in the browser. Title icon mapping covers common image, document, archive, audio and video types.</p>',
        ],
    ],
];
