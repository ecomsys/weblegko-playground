<?php

return [
    'prose' => [
        'p1' => 'Gallery is a universal image gallery from the <strong>Addons</strong> category. It shows a main image, optional thumbnails and captions, and supports keyboard navigation, swipe gestures and an optional built-in lightbox.',
    ],
    'examples' => [
        'basic-gallery' => [
            'title' => 'Basic gallery',
            'description' => 'The main image, thumbnails and captions are shown in a horizontal layout. Click a thumbnail or use the previous/next arrows to change the image. The active thumbnail is highlighted.',
            'note' => 'Use the arrow keys on the main image, Home and End to jump to the first or last image. Swipe left or right on touch screens.',
        ],
        'vertical-thumbnails' => [
            'title' => 'Vertical thumbnails',
            'description' => 'Set <code>orientation=&quot;vertical&quot;</code> to place thumbnails in a column next to the main image. On narrow screens the thumbnails become a horizontal row.',
            'note' => 'Swipe direction follows the orientation: horizontal uses left/right, vertical uses up/down.',
        ],
        'lightbox-integration' => [
            'title' => 'Lightbox integration',
            'description' => 'Set <code>lightbox</code> to open the current image in a fullscreen viewer. The viewer has previous/next navigation, zoom on click, Escape to close and focus return.',
            'note' => 'The lightbox is built into Gallery and does not require a separate Lightbox component. It shares the same images and captions.',
        ],
        'compact-gallery' => [
            'title' => 'Without thumbnails or captions',
            'description' => 'Disable thumbnails and captions for a compact gallery. Set <code>loop=&quot;false&quot;</code> to stop navigation at the first and last image.',
            'note' => 'Without thumbnails the previous/next arrows and keyboard still work. The counter shows the current position.',
        ],
    ],
    'api' => [
        'x-ui::gallery' => [
            'description' => 'renders a main image stage, optional thumbnails and an optional lightbox.',
            'props' => [
                'images' => 'Array of images. Each item is a URL string or an array with src, alt and caption.',
                'orientation' => 'Thumbnail layout: horizontal or vertical.',
                'initial' => 'Zero-based index of the initially selected image.',
                'loop' => 'Wraps navigation from the last image to the first and back.',
                'captions' => 'Shows captions from the images array.',
                'thumbnails' => 'Shows the thumbnail strip.',
                'lightbox' => 'Enables the built-in fullscreen viewer.',
                'label' => 'Accessible label for the gallery region.',
                'class' => 'Custom Tailwind classes merged with the root classes.',
            ],
            'events' => [
                'ui-gallery-change' => 'Dispatched when the active image changes. Contains index. Bubbles.',
            ],
            'slots' => [
                '—' => 'No slots. Images are passed through the images prop.',
            ],
            'notes' => '<p>Keyboard: ArrowLeft, ArrowRight, Home and End on the stage. In the lightbox: Escape closes, arrow keys navigate, plus and minus zoom. Focus moves to the close button on open and returns to the trigger on close.</p>',
        ],
    ],
];
