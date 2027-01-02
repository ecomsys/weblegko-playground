<?php

return [
    'prose' => [
        'p1' => 'Before / After Slider is an interactive image comparison component from the <strong>Addons</strong> category. Two images are stacked and a draggable divider reveals the appropriate part of each image. It supports mouse, touch and keyboard.',
    ],
    'examples' => [
        'basic-compare' => [
            'title' => 'Basic comparison',
            'description' => 'Drag the handle or click anywhere on the image to move the divider. The first image is shown on the before side and the second on the after side.',
            'note' => 'On touch screens the gesture is captured horizontally while vertical scrolling still works. The slider is accessible as a role=slider control.',
        ],
        'vertical' => [
            'title' => 'Vertical orientation',
            'description' => 'Set <code>orientation=&quot;vertical&quot;</code> to move the divider from top to bottom. Labels are placed in the corners and remain optional.',
            'note' => 'Keyboard: ArrowUp and ArrowDown change the position vertically. Home and End move to 0% and 100%.',
        ],
        'initial-position' => [
            'title' => 'Initial position',
            'description' => 'Set <code>position</code> from 0 to 100 to choose the starting divider position. The default is 50.',
            'note' => 'The position is a percentage of the frame width for horizontal orientation and of the frame height for vertical orientation.',
        ],
        'event-and-disabled' => [
            'title' => 'Change event and disabled state',
            'description' => 'The <code>ui-before-after-change</code> event reports the current position. Set <code>disabled</code> to block dragging and keyboard changes.',
            'note' => 'Labels use small translucent surfaces so they stay readable on bright and dark images in both themes.',
        ],
    ],
    'api' => [
        'x-ui::before-after-slider' => [
            'description' => 'renders two stacked images with a draggable comparison divider.',
            'props' => [
                'before' => 'URL of the before image.',
                'after' => 'URL of the after image.',
                'beforeAlt' => 'Alternative text for the before image.',
                'afterAlt' => 'Alternative text for the after image.',
                'beforeLabel' => 'Optional label shown in the before corner.',
                'afterLabel' => 'Optional label shown in the after corner.',
                'position' => 'Initial divider position from 0 to 100.',
                'orientation' => 'Divider orientation: horizontal or vertical.',
                'disabled' => 'Disables pointer and keyboard interaction.',
                'label' => 'Accessible label for the slider handle.',
                'class' => 'Custom Tailwind classes merged with the root classes; use it to change the aspect ratio or width.',
            ],
            'events' => [
                'ui-before-after-change' => 'Dispatched when the divider position changes. Contains position as a number from 0 to 100. Bubbles.',
            ],
            'slots' => [
                '—' => 'No slots. Images are passed as props.',
            ],
            'notes' => '<p>The handle is a <code>button</code> with <code>role=&quot;slider&quot;</code>, <code>aria-valuemin</code>, <code>aria-valuemax</code> and <code>aria-valuenow</code>. Arrow keys change the position by 5%, Shift+Arrow by 10%. The root uses <code>touch-action</code> to keep page scrolling available.</p>',
        ],
    ],
];
