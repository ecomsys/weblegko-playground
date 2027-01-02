<?php

return [
    'prose' => [
        'p1' => 'Image Cropper is a media component from the <strong>Addons</strong> category. It lets users move and resize a crop area over an image, with optional aspect ratio lock, grid lines and keyboard controls. Crop values are reported as percentages.',
    ],
    'examples' => [
        'basic' => [
            'title' => 'Free crop area',
            'description' => 'Drag the crop box to move it, or drag a corner handle to resize it. On release and on keyboard change, <code>ui-image-cropper-change</code> reports <code>x</code>, <code>y</code>, <code>width</code> and <code>height</code> in percent.',
            'note' => 'Focus the crop box and use arrow keys to move. Hold Shift and use arrow keys to resize.',
        ],
        'aspect' => [
            'title' => 'Aspect ratio lock',
            'description' => 'Set <code>aspect="16/9"</code>, <code>1</code>, <code>4/3</code> or a number. The crop area keeps the ratio while resizing and normalizes on load.',
            'note' => 'The ratio is calculated in displayed pixels, so the frame keeps the image proportions.',
        ],
        'square-disabled' => [
            'title' => 'Square, no grid and disabled',
            'description' => 'Use <code>aspect="1"</code> with <code>show-grid="false"</code> for a clean crop area. A disabled cropper keeps the box visible but blocks dragging, resizing and keyboard changes.',
            'note' => 'When disabled, corner handles are not rendered.',
        ],
    ],
    'api' => [
        'x-ui::image-cropper' => [
            'description' => 'renders an interactive crop area over an image.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the root classes.',
                'src' => 'Image URL.',
                'alt' => 'Alt text for the image.',
                'aspect' => 'Aspect ratio: free, a number, or a ratio such as 16/9 or 4/3.',
                'initial' => 'Initial crop in percent with x, y, width and height.',
                'showGrid' => 'Shows the rule-of-thirds grid inside the crop area.',
                'disabled' => 'Blocks dragging, resizing and keyboard changes.',
                'label' => 'Accessible label for the crop box.',
                'minSize' => 'Minimum crop width and height in percent.',
            ],
            'events' => [
                'ui-image-cropper-change' => 'Dispatched after a drag, resize or keyboard change. Detail: { x, y, width, height } in percent. Bubbles.',
            ],
            'slots' => [
                '—' => 'No slots.',
            ],
            'notes' => '<p>The component reports crop coordinates only. To export pixels, use the coordinates in a canvas or send them to a server together with the original image. Pointer Events handle mouse and touch.</p>',
        ],
    ],
];
