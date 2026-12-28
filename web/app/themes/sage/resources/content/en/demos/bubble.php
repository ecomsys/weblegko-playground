<?php

return [
    'prose' => [
        'p1' => 'Bubble is the visible message surface. It supports alignment, variants, grouped messages and reaction clusters. The examples below use the existing public API only: <code>x-ui::bubble</code>, <code>x-ui::bubble-group</code>, <code>x-ui::bubble-content</code> and <code>x-ui::bubble-reactions</code>.',
    ],
    'examples' => [
        'conversation' => [
            'title' => 'Conversation',
            'description' => 'A realistic fragment of a two-person conversation. Incoming messages stay on the left, outgoing messages stay on the right, and consecutive messages from one sender are grouped.',
            'note' => 'Reaction clusters are placed on individual messages. The outer spacing leaves room for the absolutely positioned clusters.',
        ],
        'message-variants' => [
            'title' => 'Message variants',
            'description' => 'Each supported Bubble variant in a separate, readable row. Variant names are shown as plain labels rather than mixed into one conversation.',
            'note' => 'Ghost removes the surface and the 80% max-width limit.',
        ],
        'reactions' => [
            'title' => 'Reactions',
            'description' => 'BubbleReactions is an absolutely positioned cluster. It can be placed on the top or bottom and aligned to either side.',
            'note' => 'The chips are slot content. Active styling is applied to that content because BubbleReactions has no active-state prop.',
        ],
        'bubble-groups' => [
            'title' => 'Bubble groups',
            'description' => 'Multiple bubbles from one sender can be grouped. The group keeps consistent spacing, while separate groups create clearer turn boundaries.',
            'note' => 'Outgoing bubbles use align=end individually; the group itself remains a simple flex column.',
        ],
    ],
    'api' => [
        'x-ui::bubble' => [
            'description' => 'message bubble with variants, alignment, groups and reactions.',
            'props' => [
                'variant' => 'default, secondary, muted, tinted, outline, ghost or destructive.',
                'align' => 'start or end. Affects self alignment.',
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Bubble Content and Bubble Reactions.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::bubble-group</code> — wrapper with <code>flex flex-col gap-2</code> for a conversation.</li>
        <li><code>x-ui::bubble-content</code> — the visible surface; props <code>variant</code> and <code>align</code> mirror Bubble. It can be a button or anchor.</li>
        <li><code>x-ui::bubble-reactions</code> — props <code>side</code> (top/bottom) and <code>align</code> (start/end); absolutely positioned cluster.</li>
      </ul>
      <p class="mt-2">A11y: Bubble has no role; use Message or list semantics around it. Bubble Content as button/anchor handles focus and keyboard. Reactions are decorative unless they contain buttons. Colour variants rely on theme tokens and adapt to dark mode.</p>
      <p class="mt-2">Limitations: max width is 80% of the container; ghost variant removes the surface and max width. Reactions are absolutely positioned and can overlap adjacent content, so surrounding spacing must account for them. Bubble is inline layout and is not portaled.</p>',
        ],
    ],
];
