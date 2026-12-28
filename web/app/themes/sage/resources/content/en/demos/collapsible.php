<?php

return [
    'prose' => [
        'p1' => 'Collapsible shows or hides one region of content from a trigger you design yourself. Use it for order summaries, extra filters, details panels or any place where a small part of the page should be expandable. Unlike Accordion it has no built-in styling and no icon, so you control the trigger markup completely.',
    ],
    'examples' => [
        'basic-collapsible' => [
            'title' => 'Basic collapsible',
            'description' => 'Wrap the trigger and the content in Collapsible. Collapsible Trigger is a button, and Collapsible Content is shown when the collapsible is open. Give the trigger your own classes to match the surrounding interface.',
            'note' => 'The trigger gets aria-expanded and data-state=&quot;open|closed&quot;. Content toggles with x-show and keeps its DOM while closed.',
        ],
        'open-by-default' => [
            'title' => 'Open by default',
            'description' => 'Set open to true to show the content on first render. This is useful for details that most users need, while still allowing them to collapse the section.',
            'note' => 'open only sets the initial state. The component keeps its state internally and has no change event or external setter.',
        ],
        'disabled-trigger-and-composed-content' => [
            'title' => 'Disabled trigger and composed content',
            'description' => 'Add disabled to Collapsible Trigger when the section cannot be changed. Content can hold other components, such as Badge, Separator or a small list, and the trigger can include icons.',
            'note' => 'A disabled trigger renders a disabled button and is removed from the tab order by the browser.',
        ],
    ],
    'api' => [
        'x-ui::collapsible' => [
            'description' => 'shows or hides a region of content from a custom trigger.',
            'props' => [
                'open' => 'Shows the content on first render. Initial state only.',
                'class' => 'Merged with the root classes (the root has no base styles).',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Collapsible Trigger and Collapsible Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::collapsible-trigger</code> — button with prop <code>disabled</code>; gets <code>aria-expanded</code> and <code>data-state=&quot;open|closed&quot;</code>; no base styles, pass your own classes.</li>
        <li><code>x-ui::collapsible-content</code> — content wrapper toggled by <code>x-show</code>; no base styles.</li>
      </ul>
      <p class="mt-2">A11y and keyboard: the trigger is a native button, so Enter and Space toggle the section and focus stays on the trigger. Hidden content stays in the DOM with <code>display: none</code>. The component manages its own state: <code>open</code> sets the initial state only and the library does not provide a change event or an external setter. If you need to react to changes or control the state from outside, use Accordion or compose your own Alpine state. There is no built-in animation; add transition classes to the content if needed.</p>',
        ],
    ],
];
