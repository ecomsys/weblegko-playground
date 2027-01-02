<?php

return [
    'prose' => [
        'p1' => 'Lightbox is a fullscreen image viewer from the <strong>Addons</strong> category. It works on its own and also powers the built-in Gallery viewer. Use it for product photos, previews or any image collection.',
    ],
    'examples' => [
        'basic-lightbox' => [
            'title' => 'Basic lightbox',
            'description' => 'Click the trigger to open the viewer. Use the arrows to change images, click the image to zoom and press Escape or the close button to close.',
            'note' => 'Keyboard: Escape closes, ArrowLeft and ArrowRight navigate, plus and minus zoom. Focus is kept inside the viewer and returns to the trigger after closing.',
        ],
        'custom-trigger' => [
            'title' => 'Custom trigger and initial image',
            'description' => 'Put your own content in the default slot to style the trigger. <code>initial</code> sets the first image to show (zero-based).',
            'note' => 'Without slot content the trigger shows the <code>trigger-label</code> text and a Maximize icon.',
        ],
        'no-zoom' => [
            'title' => 'Without zoom or captions',
            'description' => 'Set <code>zoom=&quot;false&quot;</code> to disable click-to-zoom and <code>captions=&quot;false&quot;</code> to hide captions.',
            'note' => 'When zoom is disabled the image is not clickable and plus/minus keys do nothing.',
        ],
        'single-image' => [
            'title' => 'Single image',
            'description' => 'A lightbox with one image has no navigation arrows. The counter is hidden as well.',
            'note' => 'This mode is useful for product photos when the gallery has only one image.',
        ],
    ],
    'api' => [
        'x-ui::lightbox' => [
            'description' => 'renders a trigger button and a fullscreen image viewer dialog.',
            'props' => [
                'images' => 'Array of images. Each item is a URL string or an array with src, alt and caption.',
                'initial' => 'Zero-based index of the initially selected image.',
                'captions' => 'Shows image captions.',
                'zoom' => 'Enables click-to-zoom, plus and minus keys.',
                'loop' => 'Wraps navigation from the last image to the first and back.',
                'open' => 'Opens the viewer on page load.',
                'triggerLabel' => 'Default trigger text when the slot is empty.',
                'label' => 'Accessible label for the dialog.',
                'class' => 'Custom Tailwind classes merged with the root classes.',
            ],
            'events' => [
                'ui-lightbox-change' => 'Dispatched when the viewer opens, closes or changes image. Contains open and index. Bubbles.',
            ],
            'slots' => [
                'default' => 'Custom trigger content. When empty, the trigger renders the label and an icon.',
            ],
            'notes' => '<p>The viewer uses <code>role=&quot;dialog&quot;</code> and <code>aria-modal=&quot;true&quot;</code>. Body scrolling is locked while it is open. Tab cycles inside the viewer. Touch swipe is supported by the browser pointer events.</p>',
        ],
    ],
];
