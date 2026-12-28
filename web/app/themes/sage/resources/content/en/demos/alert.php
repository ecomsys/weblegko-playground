<?php

return [
    'prose' => [
        'p1' => 'Alert shows an important message inline, inside the flow of the page. Use it to warn about a problem, confirm an outcome or announce a change that the user should read before continuing. Compose it from Alert, Alert Title, Alert Description and Alert Action. The variant switches between default and destructive, and an icon placed as a direct child automatically joins the title and description in a two-column grid.',
    ],
    'examples' => [
        'variants' => [
            'title' => 'Variants',
            'description' => 'Alert supports two variants: default for neutral or informational messages and destructive for errors and blocking warnings. Any other value falls back to the default style.',
            'note' => 'Use destructive only for problems that block the next step. For ordinary information, use the default variant.',
        ],
        'dismissible-alert' => [
            'title' => 'Dismissible alert',
            'description' => 'Set dismissible to render a close button with a Lucide X icon in the top-right corner. The button has aria-label=&quot;Close alert&quot;, a 32 px hit area and keyboard focus styles. Clicking it hides the alert and dispatches ui-alert-dismiss.',
            'note' => 'The close button is rendered only when dismissible is true. It closes only its own Alert. The parent can listen to ui-alert-dismiss and remove the alert from the DOM; otherwise the hidden alert stays mounted.',
        ],
        'multiple-independent-alerts' => [
            'title' => 'Multiple independent alerts',
            'description' => 'Each Alert keeps its own open state. Close one alert and the others stay visible. The reset button shows all alerts again.',
            'note' => 'Use a separate boolean for each alert, or remove the alert from the DOM in the ui-alert-dismiss handler.',
        ],
        'dynamic-content' => [
            'title' => 'Dynamic content',
            'description' => 'Switch between alert states with buttons. Each state keeps its own icon, variant and text.',
            'note' => 'Alert does not re-render itself from PHP after the first request; use Alpine state to show the right alert.',
        ],
        'practical-scenarios' => [
            'title' => 'Practical scenarios',
            'description' => 'Common feedback patterns: a successful save, a failed save, a confirmation request and an important informational notice.',
            'note' => 'Use Alert Action for a small button or link. Alert adds right padding automatically when an action is present.',
        ],
    ],
    'api' => [
        'x-ui::alert' => [
            'description' => 'inline message block for important feedback.',
            'props' => [
                'variant' => 'default or destructive. Any other value falls back to the default style. Affects visuals: yes (colours).',
                'dismissible' => 'When true, renders a close button with a Lucide X icon in the top-right corner. The button has aria-label=&quot;Close alert&quot;, a 32 px hit area and keyboard focus styles. Clicking it hides the alert and dispatches ui-alert-dismiss. Affects visuals: yes (button).',
                'class' => 'Merged with the root classes through Tailwind Merge. Affects visuals: yes.',
                'any attributes' => 'Passed to the root element. Affects visuals only if the attribute is styled with CSS.',
            ],
            'events' => [
                'ui-alert-dismiss' => 'Dispatched by uiAlert when the close button is clicked. Bubbles, so a parent can remove the alert from the DOM.',
                'ui-alert-change' => 'Dispatched by uiAlert when open changes. Bubbles.',
            ],
            'slots' => [
                'default' => 'Optional icon, Alert Title, Alert Description and Alert Action.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::alert-title</code> — semibold title; <code>data-slot=&quot;alert-title&quot;</code>. With an icon it is placed in column two; links inside are underlined on hover.</li>
        <li><code>x-ui::alert-description</code> — muted description; <code>data-slot=&quot;alert-description&quot;</code>. Text uses <code>text-balance</code> and <code>md:text-pretty</code>, supports multiple paragraphs with spacing, and underlines links. In the destructive variant it uses <code>text-destructive/90</code>.</li>
        <li><code>x-ui::alert-action</code> — absolute top-right slot for a small button or link; adds right padding to Alert (<code>pr-18</code>) while present. Positioned visually, not part of the grid.</li>
        <li>Icon — place any SVG (for example <code>x-ui::icon</code>) as a direct child of Alert to enable the two-column grid; its size defaults to <code>size-4</code> unless a size class is given, and it spans both text rows.</li>
      </ul>
      <p class="mt-2">A11y and behavior: Alert always has <code>role=&quot;alert&quot;</code> and <code>data-slot=&quot;alert&quot;</code>. There is no prop to change the role or hide it from assistive technology. Browsers and screen readers may announce any alert present on page load, so alerts should represent content that just appeared or is urgent; for static informational boxes use Card instead. Title and description are plain divs, not headings — wrap the alert in a section with your own heading when it needs to appear in the document outline. Interactive elements inside are regular buttons/links with their own focus and keyboard behavior.</p>
      <p class="mt-2">Dismiss behavior: when <code>dismissible</code> is true, Alert adds <code>x-data=&quot;uiAlert()&quot;</code> and <code>x-show=&quot;open&quot;</code> and renders a close button. The button calls <code>dismiss()</code>, sets <code>open</code> to false and dispatches <code>ui-alert-dismiss</code>. The alert is hidden with <code>display: none</code>. Use <code>x-on:ui-alert-dismiss</code> on a parent to remove it from the DOM. Without <code>dismissible</code>, Alert is static markup and has no JavaScript state.</p>
      <p class="mt-2">Limitations: only two variants (default, destructive); there is no success or warning colour variant. Alert Action is always absolutely positioned at the top-right and is not placed in the grid, so long actions may overlap multi-line titles at small widths. Alert does not animate in or out. Icons inside nested elements do not trigger the grid because the selector targets direct children only.</p>',
        ],
    ],
];
