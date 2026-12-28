<?php

return [
    'prose' => [
        'p1' => 'Table renders a responsive table with a horizontal scroll container, caption, header, body and footer. Use it for structured data such as invoices, users or settings. It is plain markup with no JavaScript; sorting, filtering and pagination are built by the page with Alpine or server rendering.',
    ],
    'examples' => [
        'basic-table' => [
            'title' => 'Basic table',
            'description' => 'Compose Table from Table Header, Table Body, Table Footer, Table Row, Table Head and Table Cell. The root container scrolls horizontally when the table is wider than its parent.',
            'note' => 'The table has caption-bottom and hover rows. Table Head cells are sticky-looking only in the sense of header styling; there is no fixed header while scrolling.',
        ],
        'wide-table-and-caption' => [
            'title' => 'Wide table and caption',
            'description' => 'Use class utilities on Table Head and Table Cell for widths and alignment. The outer container has overflow-x-auto, so wide tables scroll instead of breaking the page. Table Caption is placed below the table by default.',
            'note' => 'Table has no built-in sorting, selection or pagination. Add checkboxes or buttons inside cells, and manage row state with aria-selected or data-state on Table Row.',
        ],
    ],
    'api' => [
        'x-ui::table' => [
            'description' => 'semantic table with a horizontal scroll container.',
            'props' => [
                'class' => 'Merged with the table classes; use for width, alignment or spacing.',
                'any attributes' => 'Passed to the table element, not the scroll container.',
            ],
            'slots' => [
                'default' => 'Table Caption, Table Header, Table Body and Table Footer.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents (no own props; accept class and HTML attributes)</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::table-container</code> is rendered by Table around the table with <code>relative w-full overflow-x-auto</code>; no separate component is exposed.</li>
        <li><code>x-ui::table-header</code> (<code>thead</code>) adds <code>[&_tr]:border-b</code>.</li>
        <li><code>x-ui::table-body</code> (<code>tbody</code>) removes the border from the last row.</li>
        <li><code>x-ui::table-footer</code> (<code>tfoot</code>) adds top border, muted background and keeps the last row border off.</li>
        <li><code>x-ui::table-row</code> (<code>tr</code>) has bottom border, hover background and <code>data-[state=selected]:bg-muted</code>.</li>
        <li><code>x-ui::table-head</code> (<code>th</code>) is left-aligned, nowrap, <code>h-10 px-2 font-medium</code>, with reduced right padding when it contains a checkbox.</li>
        <li><code>x-ui::table-cell</code> (<code>td</code>) has <code>p-2 align-middle whitespace-nowrap</code>, with reduced right padding for checkbox cells.</li>
        <li><code>x-ui::table-caption</code> is placed below the table with <code>mt-4 text-sm text-muted-foreground</code>.</li>
      </ul>
      <p class="mt-2">A11y: use a <code>caption</code> (Table Caption) or <code>aria-labelledby</code> to name the table. Keep header cells as <code>th</code> and data cells as <code>td</code>; do not replace them with divs. For sortable columns, put a real button inside Table Head and update <code>aria-sort</code> on the header cell. Table Row has no built-in selection state; set <code>data-state=&quot;selected&quot;</code> and <code>aria-selected</code> when a row is selectable.</p>
      <p class="mt-2">Limitations: no fixed header, sticky columns, row selection, sorting or pagination built in. The horizontal scroll container can clip focus rings at the edges; add padding on the table or container if needed. Table is inline semantic markup, not a floating panel, and is not portaled. Very wide tables should keep header text short or use abbreviated labels.</p>',
        ],
    ],
];
