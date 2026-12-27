<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Table renders a responsive table with a horizontal scroll container, caption, header, body and footer. Use it for structured data such as invoices, users or settings. It is plain markup with no JavaScript; sorting, filtering and pagination are built by the page with Alpine or server rendering.
  </p>

  <x-playground.example
    title="Basic table"
    description="Compose Table from Table Header, Table Body, Table Footer, Table Row, Table Head and Table Cell. The root container scrolls horizontally when the table is wider than its parent."
    note="The table has caption-bottom and hover rows. Table Head cells are sticky-looking only in the sense of header styling; there is no fixed header while scrolling.">
    <x-slot:preview>
      <div class="rounded-xl border border-border">
        <x-ui::table>
          <x-ui::table-caption>Recent invoices</x-ui::table-caption>
          <x-ui::table-header>
            <x-ui::table-row>
              <x-ui::table-head class="w-24">Invoice</x-ui::table-head>
              <x-ui::table-head>Status</x-ui::table-head>
              <x-ui::table-head>Method</x-ui::table-head>
              <x-ui::table-head class="text-right">Amount</x-ui::table-head>
            </x-ui::table-row>
          </x-ui::table-header>
          <x-ui::table-body>
            <x-ui::table-row>
              <x-ui::table-cell class="font-medium">INV001</x-ui::table-cell>
              <x-ui::table-cell><x-ui::badge variant="outline">Paid</x-ui::badge></x-ui::table-cell>
              <x-ui::table-cell>Credit Card</x-ui::table-cell>
              <x-ui::table-cell class="text-right">$250.00</x-ui::table-cell>
            </x-ui::table-row>
            <x-ui::table-row>
              <x-ui::table-cell class="font-medium">INV002</x-ui::table-cell>
              <x-ui::table-cell><x-ui::badge variant="secondary">Pending</x-ui::badge></x-ui::table-cell>
              <x-ui::table-cell>PayPal</x-ui::table-cell>
              <x-ui::table-cell class="text-right">$150.00</x-ui::table-cell>
            </x-ui::table-row>
            <x-ui::table-row>
              <x-ui::table-cell class="font-medium">INV003</x-ui::table-cell>
              <x-ui::table-cell><x-ui::badge variant="destructive">Unpaid</x-ui::badge></x-ui::table-cell>
              <x-ui::table-cell>Bank Transfer</x-ui::table-cell>
              <x-ui::table-cell class="text-right">$350.00</x-ui::table-cell>
            </x-ui::table-row>
          </x-ui::table-body>
          <x-ui::table-footer>
            <x-ui::table-row>
              <x-ui::table-cell colspan="3">Total</x-ui::table-cell>
              <x-ui::table-cell class="text-right">$750.00</x-ui::table-cell>
            </x-ui::table-row>
          </x-ui::table-footer>
        </x-ui::table>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="rounded-xl border border-border">
  <x-ui::table>
    <x-ui::table-caption>Recent invoices</x-ui::table-caption>
    <x-ui::table-header>
      <x-ui::table-row>
        <x-ui::table-head class="w-24">Invoice</x-ui::table-head>
        <x-ui::table-head>Status</x-ui::table-head>
        <x-ui::table-head>Method</x-ui::table-head>
        <x-ui::table-head class="text-right">Amount</x-ui::table-head>
      </x-ui::table-row>
    </x-ui::table-header>
    <x-ui::table-body>
      <x-ui::table-row>
        <x-ui::table-cell class="font-medium">INV001</x-ui::table-cell>
        <x-ui::table-cell><x-ui::badge variant="outline">Paid</x-ui::badge></x-ui::table-cell>
        <x-ui::table-cell>Credit Card</x-ui::table-cell>
        <x-ui::table-cell class="text-right">$250.00</x-ui::table-cell>
      </x-ui::table-row>
      <x-ui::table-row>
        <x-ui::table-cell class="font-medium">INV002</x-ui::table-cell>
        <x-ui::table-cell><x-ui::badge variant="secondary">Pending</x-ui::badge></x-ui::table-cell>
        <x-ui::table-cell>PayPal</x-ui::table-cell>
        <x-ui::table-cell class="text-right">$150.00</x-ui::table-cell>
      </x-ui::table-row>
      <x-ui::table-row>
        <x-ui::table-cell class="font-medium">INV003</x-ui::table-cell>
        <x-ui::table-cell><x-ui::badge variant="destructive">Unpaid</x-ui::badge></x-ui::table-cell>
        <x-ui::table-cell>Bank Transfer</x-ui::table-cell>
        <x-ui::table-cell class="text-right">$350.00</x-ui::table-cell>
      </x-ui::table-row>
    </x-ui::table-body>
    <x-ui::table-footer>
      <x-ui::table-row>
        <x-ui::table-cell colspan="3">Total</x-ui::table-cell>
        <x-ui::table-cell class="text-right">$750.00</x-ui::table-cell>
      </x-ui::table-row>
    </x-ui::table-footer>
  </x-ui::table>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Wide table and caption"
    description="Use class utilities on Table Head and Table Cell for widths and alignment. The outer container has overflow-x-auto, so wide tables scroll instead of breaking the page. Table Caption is placed below the table by default."
    note="Table has no built-in sorting, selection or pagination. Add checkboxes or buttons inside cells, and manage row state with aria-selected or data-state on Table Row.">
    <x-slot:preview>
      <div class="rounded-xl border border-border">
        <x-ui::table>
          <x-ui::table-caption>Users</x-ui::table-caption>
          <x-ui::table-header>
            <x-ui::table-row>
              <x-ui::table-head>Name</x-ui::table-head>
              <x-ui::table-head>Email</x-ui::table-head>
              <x-ui::table-head>Role</x-ui::table-head>
              <x-ui::table-head class="text-right">Joined</x-ui::table-head>
            </x-ui::table-row>
          </x-ui::table-header>
          <x-ui::table-body>
            <x-ui::table-row>
              <x-ui::table-cell>Alice</x-ui::table-cell>
              <x-ui::table-cell>alice@example.com</x-ui::table-cell>
              <x-ui::table-cell>Admin</x-ui::table-cell>
              <x-ui::table-cell class="text-right">2025-01-12</x-ui::table-cell>
            </x-ui::table-row>
            <x-ui::table-row>
              <x-ui::table-cell>Bob</x-ui::table-cell>
              <x-ui::table-cell>bob@example.com</x-ui::table-cell>
              <x-ui::table-cell>Editor</x-ui::table-cell>
              <x-ui::table-cell class="text-right">2025-02-03</x-ui::table-cell>
            </x-ui::table-row>
          </x-ui::table-body>
        </x-ui::table>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="rounded-xl border border-border">
  <x-ui::table>
    <x-ui::table-caption>Users</x-ui::table-caption>
    <x-ui::table-header>
      <x-ui::table-row>
        <x-ui::table-head>Name</x-ui::table-head>
        <x-ui::table-head>Email</x-ui::table-head>
        <x-ui::table-head>Role</x-ui::table-head>
        <x-ui::table-head class="text-right">Joined</x-ui::table-head>
      </x-ui::table-row>
    </x-ui::table-header>
    <x-ui::table-body>
      <x-ui::table-row>
        <x-ui::table-cell>Alice</x-ui::table-cell>
        <x-ui::table-cell>alice@example.com</x-ui::table-cell>
        <x-ui::table-cell>Admin</x-ui::table-cell>
        <x-ui::table-cell class="text-right">2025-01-12</x-ui::table-cell>
      </x-ui::table-row>
      <x-ui::table-row>
        <x-ui::table-cell>Bob</x-ui::table-cell>
        <x-ui::table-cell>bob@example.com</x-ui::table-cell>
        <x-ui::table-cell>Editor</x-ui::table-cell>
        <x-ui::table-cell class="text-right">2025-02-03</x-ui::table-cell>
      </x-ui::table-row>
    </x-ui::table-body>
  </x-ui::table>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::table',
    'description' => 'semantic table with a horizontal scroll container.',
    'props' => [
      ['class', 'string', '—', 'Merged with the table classes; use for width, alignment or spacing.'],
      ['any attributes', 'attributes', '—', 'Passed to the table element, not the scroll container.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Table Caption, Table Header, Table Body and Table Footer.'],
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
  ])
</div>
