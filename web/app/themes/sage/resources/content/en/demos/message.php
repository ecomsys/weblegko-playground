<?php

return [
    'prose' => [
        'p1' => 'This page demonstrates the message component family. The first example preserves the full original showcase; the second shows a compact variant. See the API Reference for props, slots and limitations.',
    ],
    'examples' => [
        'full-showcase' => [
            'title' => 'Full showcase',
            'description' => 'The original demonstration of all variants, sizes and states for this component.',
            'note' => 'Preserved without changes. Use it as a reference for composition.',
        ],
        'compact-variant' => [
            'title' => 'Compact variant',
            'description' => 'A smaller subset of the same component for dense layouts.',
            'note' => 'Props and slots are identical to the full showcase.',
        ],
    ],
    'api' => [
        'x-ui::message' => [
            'description' => 'message row with alignment and variant.',
            'props' => [
                'align' => 'start or end.',
                'variant' => 'default or other variants supported by the class map.',
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Message Content and Message Header.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::message-content</code> and <code>x-ui::message-header</code> — layout wrappers for content and header text.</li>
      </ul>
      <p class="mt-2">A11y: Message has no fixed role. Use list or article semantics for a transcript. Alignment is visual; do not rely on alignment alone to convey authorship. The component has no keyboard behavior.</p>
      <p class="mt-2">Limitations: Message is a layout wrapper; bubbles carry the visual surface. It is inline layout and is not portaled.</p>',
        ],
    ],
];
