<?php

return [
    'prose' => [
        'p1' => 'Tabs switch between related views in one place without leaving the page. Use them for settings groups, account sections or detail panels when the content is related and users compare a few views. Tabs List holds the triggers, and each Tabs Content is shown only while its trigger is active. The active view is also emitted as a ui-tabs-change event.',
    ],
    'examples' => [
        'basic-tabs' => [
            'title' => 'Basic tabs',
            'description' => 'Put Tabs List and Tabs Content elements inside Tabs. Every Tabs Trigger and Tabs Content needs the same value. The value prop on Tabs selects the initial tab; the first trigger is used when value is omitted.',
            'note' => 'Tabs List has role=&quot;tablist&quot;, triggers have role=&quot;tab&quot;, aria-selected and roving tabindex, and content panels have role=&quot;tabpanel&quot;. The default variant uses a muted background for the list.',
        ],
        'line-variant' => [
            'title' => 'Line variant',
            'description' => 'Set variant=&quot;line&quot; on Tabs List for an underline style with a transparent background. The active trigger gets a bottom line in horizontal orientation (or a right line in vertical orientation).',
            'note' => 'Variant is set on Tabs List, not on Tabs. It accepts default and line.',
        ],
        'vertical-orientation' => [
            'title' => 'Vertical orientation',
            'description' => 'Set orientation=&quot;vertical&quot; on Tabs to place the list on the left and the content on the right. The list becomes a vertical column and the active line, if you use the line variant, is drawn on the right edge of the trigger.',
            'note' => 'In vertical orientation ArrowUp and ArrowDown move between triggers; in horizontal orientation ArrowLeft and ArrowRight do. Home and End work in both orientations.',
        ],
        'disabled-tab-and-change-event' => [
            'title' => 'Disabled tab and change event',
            'description' => 'Add disabled to a Tabs Trigger to make it unavailable. Listen to ui-tabs-change on an ancestor to react to the selected tab; the event detail contains the selected value.',
            'note' => 'Disabled triggers are skipped by the arrow keys and cannot be focused. Content keeps its DOM state while hidden with x-show, so form values survive switching tabs.',
        ],
    ],
    'api' => [
        'x-ui::tabs' => [
            'description' => 'groups tab triggers and their content panels.',
            'props' => [
                'value' => 'Value of the tab that is active on first render. When omitted, the first enabled trigger is selected.',
                'orientation' => 'horizontal or vertical. Changes layout and which arrow keys switch tabs.',
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'events' => [
                'ui-tabs-change' => 'Fires from the Tabs root when a tab is selected by click or keyboard.',
            ],
            'slots' => [
                'default' => 'Tabs List and Tabs Content elements.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::tabs-list</code> — tab list with <code>role=&quot;tablist&quot;</code>; prop <code>variant</code>: <code>default</code> (muted background) or <code>line</code> (underline, transparent background). Accepts <code>class</code> and attributes.</li>
        <li><code>x-ui::tabs-trigger</code> — tab button; required prop <code>value</code>, optional <code>disabled</code>. Gets <code>role=&quot;tab&quot;</code>, <code>aria-selected</code>, <code>data-state=&quot;active|inactive&quot;</code> and roving <code>tabindex</code> (0 for the active tab, -1 for others).</li>
        <li><code>x-ui::tabs-content</code> — panel with <code>role=&quot;tabpanel&quot;</code>; required prop <code>value</code>. Shown with <code>x-show</code> when its value equals the active tab; hidden panels stay in the DOM.</li>
      </ul>
      <p class="mt-2">A11y and keyboard: focus the active trigger, then ArrowLeft/ArrowRight (or ArrowUp/ArrowDown in vertical orientation) switch tabs, Home and End jump to the first and last enabled trigger, and disabled triggers are skipped. The active tab receives focus and selection follows focus. Tabs is not a full ARIA tabpanel wiring with <code>aria-controls</code>; connect panels to triggers with your own ids if your content needs that. State is internal after first render: <code>value</code> sets the initial tab only, and there is no external setter or two-way binding. Use <code>ui-tabs-change</code> to observe changes.</p>',
        ],
    ],
];
