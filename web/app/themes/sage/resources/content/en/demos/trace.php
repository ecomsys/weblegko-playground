<?php

return [
    'prose' => [
        'p1' => 'This page demonstrates the trace component family. The first example preserves the full original showcase; the second shows a compact variant. See the API Reference for props, slots and limitations.',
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
        'x-ui::trace' => [
            'description' => 'trace of agent/tool steps with statuses and collapsible details.',
            'props' => [
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Trace Line and Trace Collapsible.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::trace-line</code> — prop <code>status</code>: running, pending, error or null. Contains Trace Icon, Trace Title and Trace Description.</li>
        <li><code>x-ui::trace-icon</code>, <code>x-ui::trace-title</code>, <code>x-ui::trace-description</code> — layout wrappers.</li>
        <li><code>x-ui::trace-collapsible</code> — prop <code>open</code> (bool). Contains Trigger and Content.</li>
        <li><code>x-ui::trace-collapsible-trigger</code> and <code>x-ui::trace-collapsible-content</code> — wrappers for collapsible details.</li>
      </ul>
      <p class="mt-2">A11y: Trace Collapsible trigger is a real button with aria-expanded and focus ring; content is toggled with x-show. Status colours should be accompanied by text or icons. The component has no keyboard behavior beyond native elements.</p>
      <p class="mt-2">Limitations: no automatic status transitions or timing; the application updates status and description. Trace is inline layout and is not portaled.</p>',
        ],
    ],
];
