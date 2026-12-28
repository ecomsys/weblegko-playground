<?php

return [
    'prose' => [
        'p1' => 'Aspect Ratio keeps a box at a fixed width-to-height ratio while its width changes. Use it for images, videos, maps and media placeholders so the layout does not jump while content loads. The ratio prop accepts any CSS aspect-ratio value such as 16/9, 4/3 or 1/1.',
    ],
    'examples' => [
        '16-by-9-media-placeholder' => [
            'title' => '16 by 9 media placeholder',
            'description' => 'Set ratio=&quot;16/9&quot; on Aspect Ratio and give it a width limit. The child fills the box; put overflow-hidden and rounded corners on the wrapper or on Aspect Ratio when you show media.',
            'note' => 'The ratio is applied as an inline aspect-ratio style. The root is relative and w-full, so the parent controls the width.',
        ],
        'square-and-4-by-3-variants' => [
            'title' => 'Square and 4 by 3 variants',
            'description' => 'Use different ratios for avatars, thumbnails or preview cards. Children can fill the box with size-full or w-full h-full; an image needs object-cover so it is not stretched.',
            'note' => 'Aspect Ratio does not crop content by itself. Use overflow-hidden and object-cover on the media when the image has a different ratio.',
        ],
        'video-embed' => [
            'title' => 'Video embed',
            'description' => 'Wrap an iframe in Aspect Ratio with ratio=&quot;16/9&quot; to keep a responsive video player. Give the iframe size-full, border-0 and rounded corners on the wrapper.',
            'note' => 'The iframe is a real element with title for accessibility. In production, load third-party embeds only after consent if your privacy policy requires it.',
        ],
    ],
    'api' => [
        'x-ui::aspect-ratio' => [
            'description' => 'constrains its child to a fixed width-to-height ratio.',
            'props' => [
                'ratio' => 'Any CSS aspect-ratio value, for example 16/9, 4/3, 1/1 or 21/9.',
                'class' => 'Merged with the root classes; add overflow-hidden and rounded-* for media.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Content that should keep the ratio; it should fill the box (size-full).',
            ],
            'notes' => '<p>The root is a relative full-width <code>div</code> with <code>data-slot=&quot;aspect-ratio&quot;</code> and an inline <code>style=&quot;aspect-ratio: …&quot;</code>. There is no JavaScript, no state, no events and no roles. The ratio is applied directly, so custom values work without configuration.</p>
      <p class="mt-2">Children: use <code>size-full</code> for a fill layer, or <code>absolute inset-0</code> for overlays. Images and videos need <code>object-cover</code> (or <code>contain</code>) to avoid distortion. For images, <code>overflow-hidden</code> and <code>rounded-*</code> are usually set on Aspect Ratio.</p>
      <p class="mt-2">Limitations: relies on the CSS <code>aspect-ratio</code> property (all current browsers). It does not crop, lazy-load or reserve space for absent media; a child taller than the ratio overflows unless the root or child clips it. It never takes focus and is not a landmark.</p>',
        ],
    ],
];
