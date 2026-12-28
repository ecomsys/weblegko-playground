<?php

return [
    'prose' => [
        'p1' => 'Scroll Area is a styled scroll container. It keeps native scrolling and adds a custom scrollbar whose visible thickness and invisible hit area can be tuned with CSS variables. Use it for long lists, side panels, code viewers and horizontal chip rows.',
        'h21' => 'Scrollbar comparison',
        'p2' => 'All examples below use the same container size and comparable content. The only intentional difference is the scrollbar configuration.',
        'h22' => 'Scrollbar visibility',
        'p3' => 'Visibility modes control whether the custom scrollbar stays visible or reveals itself on interaction. The hit area stays unchanged.',
        'h23' => 'Chat — Thin Idle Scrollbar',
        'p4' => 'A chat transcript that uses MessageScroller state and ScrollArea thin idle scrollbar in a single scroll container.',
        'p5' => 'How the integration works',
        'li1' => 'ScrollArea owns the single scroll viewport and the custom scrollbar with hit area.',
        'li2' => 'MessageScroller state is attached to a wrapper, with <code>x-data=&quot;&quot;</code> on ScrollArea so its viewport registers as <code>$refs.viewport</code>.',
        'li3' => 'Attributes <code>scrollbar-visibility=&quot;hover&quot;</code>, <code>scrollbar-size</code> and <code>scrollbar-idle-size</code> control visible thickness.',
        'li4' => 'New messages are appended to the viewport; MessageScroller auto-follow keeps the latest message in view when at the live edge.',
        'h24' => 'ScrollArea, Carousel and plain CSS overflow',
        'h31' => 'ScrollArea',
        'p6' => 'For large content inside a fixed area. Native scrolling in any direction. The user chooses the position.',
        'h32' => 'Carousel',
        'p7' => 'For browsing a sequence of items. Adds scroll snap and optional previous/next buttons.',
        'h33' => 'Plain CSS overflow',
        'p8' => 'For simple cases where the default browser scrollbar is enough and no component API is needed.',
    ],
    'examples' => [
        'a-default-scrollbar' => [
            'title' => 'A. Default scrollbar',
            'description' => 'Library defaults: --scrollbar-size 0.375rem and --scrollbar-hit-area 1rem.',
            'note' => 'Use this as the baseline for comparison.',
        ],
        'b-thin-scrollbar' => [
            'title' => 'B. Thin scrollbar',
            'description' => 'A thinner visible thumb while keeping a usable hit area.',
            'note' => 'Visible thickness is 0.2rem.',
        ],
        'c-thick-scrollbar' => [
            'title' => 'C. Thick scrollbar',
            'description' => 'A thicker visible thumb for coarse pointers or touch.',
            'note' => 'Visible thickness is 0.75rem.',
        ],
        'd-custom-size' => [
            'title' => 'D. Custom size',
            'description' => 'Set your own visible thickness and hit area with CSS variables on the root.',
            'note' => 'Change --scrollbar-size for the visible thumb and --scrollbar-hit-area for the invisible grab area.',
        ],
        'e-horizontal-scrollbar' => [
            'title' => 'E. Horizontal scrollbar',
            'description' => 'The same variables control the horizontal thumb. Its height is --scrollbar-size and its track height is --scrollbar-hit-area.',
            'note' => 'Scroll sideways with the mouse wheel while holding Shift, a horizontal touchpad gesture, or by dragging the thumb.',
        ],
        'f-hit-area' => [
            'title' => 'F. Hit area',
            'description' => 'The visible thumb stays at the default 0.375rem while the invisible grab area grows to 1.75rem.',
            'note' => 'This makes the scrollbar easier to grab without changing its visual thickness.',
        ],
        'always-visible' => [
            'title' => 'Always visible',
            'description' => 'scrollbar-visibility is always by default. The scrollbar keeps the given thickness.',
            'note' => 'Visible thickness is 0.5rem.',
        ],
        'reveal-on-hover-thin-idle' => [
            'title' => 'Reveal on hover (thin idle)',
            'description' => 'In idle state the scrollbar is thin. It expands on hover, scroll or drag.',
            'note' => 'Idle thickness is 0.2rem, active thickness is 0.75rem.',
        ],
        'reveal-on-hover-hidden-idle' => [
            'title' => 'Reveal on hover (hidden idle)',
            'description' => 'In idle state the scrollbar is invisible but keeps its hit area. It appears on hover, scroll or drag.',
            'note' => 'Use scrollbar-idle-size 0 for the hidden idle state.',
        ],
        'chat-thin-idle-scrollbar' => [
            'title' => 'Chat — Thin Idle Scrollbar',
            'description' => 'Example of a chat interface using MessageScroller with a subtle scrollbar that expands during interaction.',
            'note' => 'ScrollArea provides the scrollbar and hit area; MessageScroller provides auto-follow, jump buttons and scroll state. Both work on the same viewport.',
        ],
    ],
    'api' => [
        'x-ui::scroll-area' => [
            'description' => 'styled scroll container with a custom scrollbar driven by CSS variables.',
            'props' => [
                'class' => 'Merged with the root classes; set height, width, border and radius here.',
                'style' => 'Use --scrollbar-size, --scrollbar-idle-size and --scrollbar-hit-area to tune the scrollbar.',
                'scrollbar-visibility' => 'always keeps the scrollbar visible; hover reveals it on interaction.',
                'scrollbar-size' => 'Visible scrollbar thickness in the active state.',
                'scrollbar-idle-size' => 'Visible thickness in idle state for hover mode. Use 0 for a fully hidden idle scrollbar.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Scrollable content placed inside the viewport.',
            ],
            'notes' => '<p>Markup: a root <code>div</code> with <code>data-slot=&quot;scroll-area&quot;</code>, a viewport with <code>data-slot=&quot;scroll-area-viewport&quot;</code>, and custom vertical and horizontal scrollbar tracks with thumbs. The viewport keeps <code>tabindex=&quot;0&quot;</code> and a <code>focus-visible</code> ring. Native scrollbars are hidden with the <code>no-scrollbar</code> utility, but native scrolling remains active.</p>
      <p class=\\"mt-2\\">Variables: <code>--scrollbar-size</code> controls the visible thumb thickness in the active state (default 0.375rem). <code>--scrollbar-idle-size</code> controls the visible thickness in idle state for hover mode (default 0.2rem; use 0 for a fully hidden idle scrollbar). <code>--scrollbar-hit-area</code> controls the invisible grab area (default 1rem). The thumb length is calculated by JavaScript from the ratio of visible size to content size. The hit area must be at least as large as the visible size.</p>
      <p class=\\"mt-2\\">Visibility: <code>always</code> keeps the scrollbar visible at all times. <code>hover</code> shows a thin or hidden scrollbar in idle state and expands it on hover, wheel or touchpad scroll, and during drag. The scrollbar reveals for about 1.2 seconds after scrolling. On devices without hover it stays visible. Transitions are disabled when <code>prefers-reduced-motion</code> is set.</p>
      <p class=\\"mt-2\\">Supported input: mouse wheel, horizontal touchpad gestures, Shift + mouse wheel, scrollbar dragging, touch swipe and keyboard. Floating components opened inside Scroll Area use the shared portal and are not clipped.</p>',
        ],
    ],
];
