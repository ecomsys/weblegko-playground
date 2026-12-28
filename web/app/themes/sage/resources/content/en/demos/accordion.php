<?php

return [
    'prose' => [
        'p1' => 'Accordion shows a list of collapsible sections. Use it to group related content and let users open only the parts they need, for example FAQ items, settings sections or long descriptions. Each section can be opened by its trigger, and users can move between triggers with the arrow keys, Home and End.',
    ],
    'examples' => [
        'basic-accordion' => [
            'title' => 'Basic accordion',
            'description' => 'Put Accordion Item, Accordion Trigger and Accordion Content inside Accordion. In single mode only one item is open at a time. The value prop sets the item that is open on first render.',
            'note' => 'Triggers are buttons with aria-expanded and data-state. Content uses x-show and the accordion open/close animation. By default single mode is collapsible: clicking the open trigger closes it.',
        ],
        'multiple-open-items' => [
            'title' => 'Multiple open items',
            'description' => 'Set type to multiple to let several sections stay open at the same time. Pass an array to value when more than one item should be open initially.',
            'note' => 'In multiple mode value accepts an array of item values. The event ui-accordion-change always carries the whole array of open values.',
        ],
        'disabled-trigger-and-non-collapsible-mode' => [
            'title' => 'Disabled trigger and non-collapsible mode',
            'description' => 'Add disabled to Accordion Trigger to make a section unavailable. Set collapsible to false in single mode if the open section must stay open until another section is selected.',
            'note' => 'Disabled triggers are skipped by keyboard navigation (arrow keys, Home and End). Content is not rendered as an interactive control until the item is open.',
        ],
        'reaction-on-change-and-rich-content' => [
            'title' => 'Reaction on change and rich content',
            'description' => 'Listen to ui-accordion-change on an ancestor element to read the current open values. Accordion Content accepts any Blade markup, including links, lists and buttons.',
            'note' => 'The event detail is { value: string[] } and bubbles from the Accordion root. Accordion state is internal: the value prop only sets the initial state, there is no separate controlled prop or setter.',
        ],
    ],
    'api' => [
        'x-ui::accordion' => [
            'description' => 'renders a list of collapsible sections.',
            'props' => [
                'type' => 'Single mode keeps one item open. Use \'multiple\' to allow several open items.',
                'collapsible' => 'In single mode, allows the open item to be closed by clicking it again.',
                'value' => 'Item value (string) or array of values (multiple mode) that are open on first render.',
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'events' => [
                'ui-accordion-change' => 'Fires from the Accordion root when an item opens or closes. In single mode value contains zero or one entry.',
            ],
            'slots' => [
                'default' => 'Accordion Item elements.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::accordion-item</code> — section wrapper; required prop <code>value</code> (string); attribute <code>data-value</code>.</li>
        <li><code>x-ui::accordion-trigger</code> — header button; prop <code>disabled</code>. Gets <code>aria-expanded</code>, <code>data-state=&quot;open|closed&quot;</code> and a rotating chevron icon.</li>
        <li><code>x-ui::accordion-content</code> — panel with <code>x-show</code> and open/close animation; accepts any markup in the default slot.</li>
      </ul>
      <p class="mt-2">A11y and keyboard: triggers are native buttons, so Enter and Space toggle them. Inside the accordion ArrowUp and ArrowDown move focus between enabled triggers, Home and End jump to the first and last trigger; disabled triggers are skipped. State is internal after first render: <code>value</code> only sets the initial open items and there is no external setter or two-way binding. Use the <code>ui-accordion-change</code> event to observe changes. Hidden content stays in the DOM with <code>display: none</code> and is not focusable while closed.</p>',
        ],
    ],
];
