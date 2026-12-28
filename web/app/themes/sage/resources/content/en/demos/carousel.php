<?php

return [
    'prose' => [
        'p1' => 'Carousel is a light scroll-snap track with previous and next buttons. It is built on native scrolling and CSS scroll snap. It supports horizontal and vertical orientation, slides of different sizes, configurable gaps, mouse, touch, trackpad and keyboard navigation. It has no loop, autoplay, plugins or slide index API.',
        'h21' => 'What Carousel does not do',
        'p2' => 'Carousel is intentionally small. It does not provide, and is not planned to provide:',
        'li1' => 'Infinite looping.',
        'li2' => 'Autoplay or timers.',
        'li3' => 'Complex transition effects.',
        'li4' => 'Drag physics or inertia beyond native scrolling.',
        'li5' => 'Responsive breakpoint logic beyond CSS classes.',
        'li6' => 'Plugin system or external slide index API.',
        'p3' => 'If you need a full slider engine, use a dedicated library. Carousel is for native scroll-snap browsing.',
    ],
    'examples' => [
        'a-basic-horizontal-carousel' => [
            'title' => 'A. Basic horizontal carousel',
            'description' => 'The simplest form: Carousel wraps Carousel Content, and Carousel Previous / Carousel Next. Each Carousel Item is a full-width slide by default. Add horizontal padding around the carousel so the buttons outside the track have room.',
            'note' => 'Prev and next buttons are disabled at the edges. The root is focusable (tabindex=0); arrow keys move between slides, Home and End jump to the start and end.',
        ],
        'b-vertical-carousel' => [
            'title' => 'B. Vertical carousel',
            'description' => 'Set orientation=&quot;vertical&quot; to scroll slides up and down. Previous and next buttons move above and below the track and rotate their icons. Add vertical padding so the buttons have room. Slides fill the carousel height.',
            'note' => 'For vertical mode, set a height on the carousel root (for example h-56 or h-72) and make slide content fill that height. ArrowUp / ArrowDown, Home and End control vertical navigation.',
        ],
        'c-multiple-slides-per-view' => [
            'title' => 'C. Multiple slides per view',
            'description' => 'Add a basis class to Carousel Item to show more than one slide at a time. basis-1/2 shows two slides; use responsive classes such as basis-full sm:basis-1/2 to change it by viewport. Carousel Content adds a negative margin and each item adds matching padding for the gap.',
            'note' => 'Every item gets role=&quot;group&quot; and aria-roledescription=&quot;slide&quot;. You can add aria-label on items if slides need names.',
        ],
        'd-different-item-sizes' => [
            'title' => 'D. Different item sizes',
            'description' => 'Slides do not have to be the same size. Set a basis-auto class on Carousel Item and give the item a width (or height in vertical mode). Navigation uses the real position of each slide, so mixed sizes scroll correctly.',
            'note' => 'When an item class contains a basis- utility, the default basis-full is not applied, so the item sizes to its content.',
        ],
        'e-custom-gap' => [
            'title' => 'E. Custom gap',
            'description' => 'Gap is configured with the gap prop on Carousel (in Tailwind spacing units, 4 units = 1 rem). The default is 4. The same value drives the negative margin on Carousel Content and the padding on each Carousel Item, so scroll positions stay correct.',
            'note' => 'Set gap=&quot;0&quot; for no gap, or gap=&quot;8&quot; for a larger gap. Because the gap is one value on the root, all slides share it.',
        ],
        'f-image-carousel' => [
            'title' => 'F. Image carousel',
            'description' => 'Carousel works with images. Keep a fixed aspect ratio and object-cover so images stay aligned. Navigation scrolls by slide, including the gap.',
            'note' => 'Images are loaded from a remote placeholder service for the demo.',
        ],
        'g-card-carousel' => [
            'title' => 'G. Card carousel',
            'description' => 'Carousel Item can hold any component from the library. Carousel does not need to know the inner structure of its slides.',
            'note' => 'Cards keep their own padding and shadows; the carousel only controls scrolling and snap.',
        ],
        'h-responsive-carousel' => [
            'title' => 'H. Responsive carousel',
            'description' => 'Slides per view can change by viewport using responsive basis classes. The carousel does not auto-calculate the number of visible slides; you control it with basis classes.',
            'note' => 'Resize the browser to see the change. The track never overflows the page horizontally.',
        ],
    ],
    'api' => [
        'x-ui::carousel' => [
            'description' => 'scroll-snap carousel with previous and next controls.',
            'props' => [
                'orientation' => 'horizontal or vertical. Changes scroll axis, arrow keys and button placement.',
                'gap' => 'Gap between slides in Tailwind spacing units (4 = 1 rem). Controls the negative margin on Carousel Content and the padding on each Carousel Item.',
                'class' => 'Merged with the root classes; set width and, for vertical, height.',
                'any attributes' => 'Passed to the root element, including style and data attributes.',
            ],
            'slots' => [
                'default' => 'Carousel Content plus the Previous and Next buttons.',
            ],
            'notes' => '<p class=\\"font-medium text-foreground\\">Subcomponents</p>
      <ul class=\\"mt-2 list-disc list-inside space-y-1\\">
        <li><code>x-ui::carousel-content</code> — wrapper with an inner scrolling track (<code>data-slot=&quot;carousel-track&quot;</code>) that uses <code>overflow-x-auto</code> (or <code>overflow-y-auto</code>), CSS scroll snap and hidden native scrollbars. Slides sit in the track.</li>
        <li><code>x-ui::carousel-item</code> — slide with <code>role=&quot;group&quot;</code>, <code>aria-roledescription=&quot;slide&quot;</code>, <code>data-slot=&quot;carousel-item&quot;</code>; full width by default. Pass basis utilities (e.g. <code>basis-1/2</code>, <code>basis-auto</code>) on the item to control slides per view or sizes.</li>
        <li><code>x-ui::carousel-previous</code> / <code>x-ui::carousel-next</code> — round icon buttons positioned absolutely outside the track (left / right for horizontal, top / bottom for vertical, rotated icon). They call <code>prev()</code> / <code>next()</code> and are disabled at the corresponding edge, so they are skipped by Tab when unavailable. Each has an <code>sr-only</code> label.</li>
      </ul>
      <p class=\\"mt-2\\">Behavior and keyboard: previous / next buttons scroll to the next or previous slide start. The track also scrolls by wheel, touch drag, trackpad and scrollbar (scrollbars hidden). The root has <code>role=&quot;region&quot;</code>, <code>aria-roledescription=&quot;carousel&quot;</code>, tabindex=0 and handles ArrowLeft / ArrowRight (horizontal), ArrowUp / ArrowDown (vertical), Home and End when focused.</p>
      <p class=\\"mt-2\\">Layout requirements: buttons are offset outside the track (<code>-left-12</code> / <code>-right-12</code> horizontally, <code>-top-12</code> / <code>-bottom-12</code> vertically), so reserve padding around the carousel (for example <code>px-12</code> or <code>py-12</code>) or they will overlap neighbouring content or be clipped by an overflow-hidden parent. The carousel does not change its own height; for vertical mode, constrain the carousel height and make slides fill it.</p>
      <p class=\\"mt-2\\">Gap handling: the gap prop sets a CSS variable on the root. Carousel Content uses it as a negative margin and each Carousel Item uses it as padding. Navigation measures real slide positions, so different sizes and gaps scroll correctly. Changing the gap at runtime requires re-rendering the carousel.</p>
      <p class=\\"mt-2\\">Limitations: no loop, autoplay, slide counter, active-index state or events. The state is derived from the track scroll position only, so it cannot be driven externally. Previous / next disabled state is recalculated on scroll and when the track resizes. Carousel is inline layout, not a floating panel, and is not portaled; content inside slides is clipped by Carousel Content (the track is the clip).</p>',
        ],
    ],
];
