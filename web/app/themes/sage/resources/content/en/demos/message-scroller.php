<?php

return [
    'prose' => [
        'p1' => 'Message Scroller manages a scrollable chat viewport with jump buttons, auto-follow and programmatic scrolling. Use it for transcripts and live streams. It is a set of components driven by Alpine uiMessageScroller state.',
    ],
    'examples' => [
        'full-showcase' => [
            'title' => 'Full showcase',
            'description' => 'The original demonstration with a long conversation, start/end buttons and programmatic jumps.',
            'note' => 'Preserved without changes.',
        ],
        'compact-variant' => [
            'title' => 'Compact variant',
            'description' => 'A short transcript with a single jump button.',
            'note' => 'Props and slots are identical.',
        ],
    ],
    'api' => [
        'x-ui::message-scroller' => [
            'description' => 'scrollable transcript viewport with jump controls and auto-follow.',
            'props' => [
                'autoScroll' => 'Passed to Message Scroller Provider options; follows new content while at the live edge.',
                'defaultScrollPosition' => 'start, end or last-anchor.',
                'class' => 'Merged with the root classes.',
            ],
            'events' => [
                'ui-message-scroller-scroll' => 'Fired on scroll with start and end booleans.',
                'ui-message-scroller-jump' => 'Fired by scrollToMessage with messageId.',
            ],
            'slots' => [
                'default' => 'Viewport, content, items and buttons.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::message-scroller-provider</code> — wrapper that provides Alpine <code>uiMessageScroller</code> state; accepts <code>class</code>.</li>
        <li><code>x-ui::message-scroller</code> — root with <code>data-slot="message-scroller"</code> and overflow hidden.</li>
        <li><code>x-ui::message-scroller-viewport</code> — scroll container; <code>x-ref="viewport"</code> and <code>x-on:scroll</code>.</li>
        <li><code>x-ui::message-scroller-content</code> and <code>x-ui::message-scroller-item</code> — props <code>message-id</code> and <code>scroll-anchor</code>.</li>
        <li><code>x-ui::message-scroller-button</code> — prop <code>direction</code> start or end; calls scrollToStart/scrollToEnd.</li>
      </ul>
      <p class="mt-2">Methods: scrollToStart, scrollToEnd, scrollToMessage(id). State: canScrollStart, canScrollEnd, following.</p>
      <p class="mt-2">A11y: the viewport is a scroll container; jump buttons are real buttons. Auto-follow only scrolls when the user is at the live edge, so manual reading is not interrupted. There is no live region for new messages; add one if needed.</p>
      <p class="mt-2">Limitations: client-side only; MutationObserver follows DOM changes. Scroll positions are not persisted. Very large transcripts can make MutationObserver expensive. The component is inline, not portaled.</p>',
        ],
    ],
];
