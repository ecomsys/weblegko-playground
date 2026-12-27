<div class="space-y-10">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Data Table is not a separate component. It is a pattern built from Table and Alpine.js. Use it when users need to search, sort and paginate a set of rows in the browser. Table provides the markup and styling; Alpine holds the rows and derives the visible subset. For server-rendered data, render rows directly in Table Body and use links or forms for pagination.
  </p>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">What is Data Table</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <p>
        Data Table is an interface for working with a collection of records. It shows rows in a table and adds three tools on top: search, sorting and pagination. The user can find a record, order the list by a column and move through large result sets without reloading the page.
      </p>
      <p>
        Use Data Table when the dataset is small enough to load once and the user benefits from quick client-side exploration: invoices, users, orders, projects or audit logs with up to a few hundred rows. When the dataset is large or changes often, sort and paginate on the server and render the rows directly.
      </p>
      <p>
        Data Table differs from a plain Table. Table is a styled HTML table and has no JavaScript. Data Table keeps the rows in memory, derives a filtered and sorted list, and renders only the current page. The visible rows are a view of the data, not the full dataset.
      </p>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">A. Basic Data Table</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The smallest Data Table is a plain Table with realistic rows. No JavaScript is needed when the data is static. This example shows the column structure and value types that later examples build on.
    </p>
    <x-playground.example
      title="Static invoice table"
      description="Render rows directly in Table Body. This is the base structure for every Data Table pattern."
      note="Use Table for structure and Badge for status values. Amounts use tabular-nums for aligned digits.">
      <x-slot:preview>
        <div class="rounded-xl border border-border">
          <x-ui::table>
            <x-ui::table-header>
              <x-ui::table-row>
                <x-ui::table-head>Invoice</x-ui::table-head>
                <x-ui::table-head>Status</x-ui::table-head>
                <x-ui::table-head>Email</x-ui::table-head>
                <x-ui::table-head class="text-right">Amount</x-ui::table-head>
                <x-ui::table-head class="text-right">Issued</x-ui::table-head>
              </x-ui::table-row>
            </x-ui::table-header>
            <x-ui::table-body>
              <x-ui::table-row>
                <x-ui::table-cell class="font-medium">INV-001</x-ui::table-cell>
                <x-ui::table-cell><x-ui::badge variant="outline">Paid</x-ui::badge></x-ui::table-cell>
                <x-ui::table-cell>alice@example.com</x-ui::table-cell>
                <x-ui::table-cell class="text-right tabular-nums">$250.00</x-ui::table-cell>
                <x-ui::table-cell class="text-right">2024-01-12</x-ui::table-cell>
              </x-ui::table-row>
              <x-ui::table-row>
                <x-ui::table-cell class="font-medium">INV-002</x-ui::table-cell>
                <x-ui::table-cell><x-ui::badge variant="secondary">Pending</x-ui::badge></x-ui::table-cell>
                <x-ui::table-cell>bob@example.com</x-ui::table-cell>
                <x-ui::table-cell class="text-right tabular-nums">$150.00</x-ui::table-cell>
                <x-ui::table-cell class="text-right">2024-02-03</x-ui::table-cell>
              </x-ui::table-row>
              <x-ui::table-row>
                <x-ui::table-cell class="font-medium">INV-003</x-ui::table-cell>
                <x-ui::table-cell><x-ui::badge variant="destructive">Failed</x-ui::badge></x-ui::table-cell>
                <x-ui::table-cell>carol@example.com</x-ui::table-cell>
                <x-ui::table-cell class="text-right tabular-nums">$350.00</x-ui::table-cell>
                <x-ui::table-cell class="text-right">2024-01-28</x-ui::table-cell>
              </x-ui::table-row>
            </x-ui::table-body>
          </x-ui::table>
        </div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
        <div class="rounded-xl border border-border">
          <x-ui::table>
            <x-ui::table-header>
              <x-ui::table-row>
                <x-ui::table-head>Invoice</x-ui::table-head>
                <x-ui::table-head>Status</x-ui::table-head>
                <x-ui::table-head>Email</x-ui::table-head>
                <x-ui::table-head class="text-right">Amount</x-ui::table-head>
                <x-ui::table-head class="text-right">Issued</x-ui::table-head>
              </x-ui::table-row>
            </x-ui::table-header>
            <x-ui::table-body>
              <x-ui::table-row>
                <x-ui::table-cell class="font-medium">INV-001</x-ui::table-cell>
                <x-ui::table-cell><x-ui::badge variant="outline">Paid</x-ui::badge></x-ui::table-cell>
                <x-ui::table-cell>alice@example.com</x-ui::table-cell>
                <x-ui::table-cell class="text-right tabular-nums">$250.00</x-ui::table-cell>
                <x-ui::table-cell class="text-right">2024-01-12</x-ui::table-cell>
              </x-ui::table-row>
              <x-ui::table-row>
                <x-ui::table-cell class="font-medium">INV-002</x-ui::table-cell>
                <x-ui::table-cell><x-ui::badge variant="secondary">Pending</x-ui::badge></x-ui::table-cell>
                <x-ui::table-cell>bob@example.com</x-ui::table-cell>
                <x-ui::table-cell class="text-right tabular-nums">$150.00</x-ui::table-cell>
                <x-ui::table-cell class="text-right">2024-02-03</x-ui::table-cell>
              </x-ui::table-row>
              <x-ui::table-row>
                <x-ui::table-cell class="font-medium">INV-003</x-ui::table-cell>
                <x-ui::table-cell><x-ui::badge variant="destructive">Failed</x-ui::badge></x-ui::table-cell>
                <x-ui::table-cell>carol@example.com</x-ui::table-cell>
                <x-ui::table-cell class="text-right tabular-nums">$350.00</x-ui::table-cell>
                <x-ui::table-cell class="text-right">2024-01-28</x-ui::table-cell>
              </x-ui::table-row>
            </x-ui::table-body>
          </x-ui::table>
        </div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">B. Searchable Data Table</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Search filters the in-memory rows by checking whether any field contains the query. The page resets to 1 on every search so the user never lands on an empty page.
    </p>
    <x-playground.example
      title="Search across all fields"
      description="The input calls search() with the field value. filtered returns only rows whose joined field values contain the query."
      note="Search is case-insensitive and covers every field in the row object. There is no per-column filter in this pattern.">
      <x-slot:preview>
@php
  $invoices = [
      ['id' => 'INV-001', 'status' => 'Paid', 'email' => 'alice@example.com', 'amount' => 250],
      ['id' => 'INV-002', 'status' => 'Pending', 'email' => 'bob@example.com', 'amount' => 150],
      ['id' => 'INV-003', 'status' => 'Paid', 'email' => 'carol@example.com', 'amount' => 350],
      ['id' => 'INV-004', 'status' => 'Failed', 'email' => 'dan@example.com', 'amount' => 450],
      ['id' => 'INV-005', 'status' => 'Paid', 'email' => 'erin@example.com', 'amount' => 550],
  ];
@endphp
<div class="space-y-4" x-data='{
  rows: @json($invoices),
  query: "",
  get filtered() {
    const q = this.query.toLowerCase();
    return this.rows.filter(row => Object.values(row).join(" ").toLowerCase().includes(q));
  }
}'>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <x-ui::input placeholder="Filter invoices..." class="max-w-xs" x-on:input="query = $event.target.value" aria-label="Filter invoices" />
    <span class="text-sm text-muted-foreground"><span x-text="filtered.length"></span> invoices</span>
  </div>
  <div class="rounded-xl border border-border">
    <x-ui::table>
      <x-ui::table-header>
        <x-ui::table-row>
          <x-ui::table-head>Invoice</x-ui::table-head>
          <x-ui::table-head>Status</x-ui::table-head>
          <x-ui::table-head>Email</x-ui::table-head>
          <x-ui::table-head class="text-right">Amount</x-ui::table-head>
        </x-ui::table-row>
      </x-ui::table-header>
      <x-ui::table-body>
        <template x-for="row in filtered" :key="row.id">
          <x-ui::table-row>
            <x-ui::table-cell class="font-medium" x-text="row.id"></x-ui::table-cell>
            <x-ui::table-cell><x-ui::badge variant="outline" x-text="row.status"></x-ui::badge></x-ui::table-cell>
            <x-ui::table-cell x-text="row.email"></x-ui::table-cell>
            <x-ui::table-cell class="text-right tabular-nums" x-text="'$' + row.amount.toFixed(2)"></x-ui::table-cell>
          </x-ui::table-row>
        </template>
      </x-ui::table-body>
    </x-ui::table>
  </div>
  <p class="text-sm text-muted-foreground" x-show="filtered.length === 0" x-cloak>No invoices match your search.</p>
</div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
@php
  $invoices = [
      ['id' => 'INV-001', 'status' => 'Paid', 'email' => 'alice@example.com', 'amount' => 250],
      ['id' => 'INV-002', 'status' => 'Pending', 'email' => 'bob@example.com', 'amount' => 150],
      ['id' => 'INV-003', 'status' => 'Paid', 'email' => 'carol@example.com', 'amount' => 350],
      ['id' => 'INV-004', 'status' => 'Failed', 'email' => 'dan@example.com', 'amount' => 450],
      ['id' => 'INV-005', 'status' => 'Paid', 'email' => 'erin@example.com', 'amount' => 550],
  ];
@endphp
<div class="space-y-4" x-data='{
  rows: @json($invoices),
  query: "",
  get filtered() {
    const q = this.query.toLowerCase();
    return this.rows.filter(row => Object.values(row).join(" ").toLowerCase().includes(q));
  }
}'>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <x-ui::input placeholder="Filter invoices..." class="max-w-xs" x-on:input="query = $event.target.value" aria-label="Filter invoices" />
    <span class="text-sm text-muted-foreground"><span x-text="filtered.length"></span> invoices</span>
  </div>
  <div class="rounded-xl border border-border">
    <x-ui::table>
      <x-ui::table-header>
        <x-ui::table-row>
          <x-ui::table-head>Invoice</x-ui::table-head>
          <x-ui::table-head>Status</x-ui::table-head>
          <x-ui::table-head>Email</x-ui::table-head>
          <x-ui::table-head class="text-right">Amount</x-ui::table-head>
        </x-ui::table-row>
      </x-ui::table-header>
      <x-ui::table-body>
        <template x-for="row in filtered" :key="row.id">
          <x-ui::table-row>
            <x-ui::table-cell class="font-medium" x-text="row.id"></x-ui::table-cell>
            <x-ui::table-cell><x-ui::badge variant="outline" x-text="row.status"></x-ui::badge></x-ui::table-cell>
            <x-ui::table-cell x-text="row.email"></x-ui::table-cell>
            <x-ui::table-cell class="text-right tabular-nums" x-text="'$' + row.amount.toFixed(2)"></x-ui::table-cell>
          </x-ui::table-row>
        </template>
      </x-ui::table-body>
    </x-ui::table>
  </div>
  <p class="text-sm text-muted-foreground" x-show="filtered.length === 0" x-cloak>No invoices match your search.</p>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">C. Sortable Data Table</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Clicking a header sorts by that column. Clicking again reverses the direction. Numbers sort numerically; other values sort as text. ISO date strings such as 2024-01-12 sort correctly because their text order matches their date order.
    </p>
    <x-playground.example
      title="Sort by column"
      description="Each header button calls sort(key). The current column and direction are tracked in sortKey and sortDir; the icon and aria-sort reflect them."
      note="Only one column is sorted at a time. Multi-column sorting is not part of this pattern.">
      <x-slot:preview>
@php
  $invoices = [
      ['id' => 'INV-001', 'status' => 'Paid', 'email' => 'alice@example.com', 'amount' => 250, 'issued' => '2024-01-12'],
      ['id' => 'INV-002', 'status' => 'Pending', 'email' => 'bob@example.com', 'amount' => 150, 'issued' => '2024-02-03'],
      ['id' => 'INV-003', 'status' => 'Paid', 'email' => 'carol@example.com', 'amount' => 350, 'issued' => '2024-01-28'],
      ['id' => 'INV-004', 'status' => 'Failed', 'email' => 'dan@example.com', 'amount' => 450, 'issued' => '2023-12-19'],
      ['id' => 'INV-005', 'status' => 'Paid', 'email' => 'erin@example.com', 'amount' => 550, 'issued' => '2024-03-01'],
  ];
@endphp
<div class="space-y-4" x-data='{
  rows: @json($invoices),
  sortKey: "id",
  sortDir: "asc",
  get sorted() {
    return [...this.rows].sort((a, b) => {
      const x = a[this.sortKey];
      const y = b[this.sortKey];
      if (typeof x === "number" && typeof y === "number") {
        return this.sortDir === "asc" ? x - y : y - x;
      }
      return this.sortDir === "asc"
        ? String(x).localeCompare(String(y))
        : String(y).localeCompare(String(x));
    });
  },
  sort(key) {
    if (this.sortKey === key) this.sortDir = this.sortDir === "asc" ? "desc" : "asc";
    else { this.sortKey = key; this.sortDir = "asc"; }
  }
}'>
  <div class="rounded-xl border border-border">
    <x-ui::table>
      <x-ui::table-header>
        <x-ui::table-row>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'id' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('id')">
              Invoice
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'id' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'id' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'status' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('status')">
              Status
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'status' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'status' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'amount' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('amount')">
              Amount
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'amount' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'amount' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'issued' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('issued')">
              Issued
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'issued' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'issued' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
        </x-ui::table-row>
      </x-ui::table-header>
      <x-ui::table-body>
        <template x-for="row in sorted" :key="row.id">
          <x-ui::table-row>
            <x-ui::table-cell class="font-medium" x-text="row.id"></x-ui::table-cell>
            <x-ui::table-cell><x-ui::badge variant="outline" x-text="row.status"></x-ui::badge></x-ui::table-cell>
            <x-ui::table-cell class="text-right tabular-nums" x-text="'$' + row.amount.toFixed(2)"></x-ui::table-cell>
            <x-ui::table-cell x-text="row.issued"></x-ui::table-cell>
          </x-ui::table-row>
        </template>
      </x-ui::table-body>
    </x-ui::table>
  </div>
</div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
@php
  $invoices = [
      ['id' => 'INV-001', 'status' => 'Paid', 'email' => 'alice@example.com', 'amount' => 250, 'issued' => '2024-01-12'],
      ['id' => 'INV-002', 'status' => 'Pending', 'email' => 'bob@example.com', 'amount' => 150, 'issued' => '2024-02-03'],
      ['id' => 'INV-003', 'status' => 'Paid', 'email' => 'carol@example.com', 'amount' => 350, 'issued' => '2024-01-28'],
      ['id' => 'INV-004', 'status' => 'Failed', 'email' => 'dan@example.com', 'amount' => 450, 'issued' => '2023-12-19'],
      ['id' => 'INV-005', 'status' => 'Paid', 'email' => 'erin@example.com', 'amount' => 550, 'issued' => '2024-03-01'],
  ];
@endphp
<div class="space-y-4" x-data='{
  rows: @json($invoices),
  sortKey: "id",
  sortDir: "asc",
  get sorted() {
    return [...this.rows].sort((a, b) => {
      const x = a[this.sortKey];
      const y = b[this.sortKey];
      if (typeof x === "number" && typeof y === "number") {
        return this.sortDir === "asc" ? x - y : y - x;
      }
      return this.sortDir === "asc"
        ? String(x).localeCompare(String(y))
        : String(y).localeCompare(String(x));
    });
  },
  sort(key) {
    if (this.sortKey === key) this.sortDir = this.sortDir === "asc" ? "desc" : "asc";
    else { this.sortKey = key; this.sortDir = "asc"; }
  }
}'>
  <div class="rounded-xl border border-border">
    <x-ui::table>
      <x-ui::table-header>
        <x-ui::table-row>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'id' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('id')">
              Invoice
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'id' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'id' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'status' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('status')">
              Status
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'status' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'status' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'amount' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('amount')">
              Amount
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'amount' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'amount' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'issued' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('issued')">
              Issued
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'issued' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'issued' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
        </x-ui::table-row>
      </x-ui::table-header>
      <x-ui::table-body>
        <template x-for="row in sorted" :key="row.id">
          <x-ui::table-row>
            <x-ui::table-cell class="font-medium" x-text="row.id"></x-ui::table-cell>
            <x-ui::table-cell><x-ui::badge variant="outline" x-text="row.status"></x-ui::badge></x-ui::table-cell>
            <x-ui::table-cell class="text-right tabular-nums" x-text="'$' + row.amount.toFixed(2)"></x-ui::table-cell>
            <x-ui::table-cell x-text="row.issued"></x-ui::table-cell>
          </x-ui::table-row>
        </template>
      </x-ui::table-body>
    </x-ui::table>
  </div>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">D. Paginated Data Table</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Pagination shows a fixed number of rows per page. Previous and Next move between pages and are disabled at the boundaries. The page indicator shows the current page and the total.
    </p>
    <x-playground.example
      title="Page through rows"
      description="page and perPage define the visible slice. pages is derived from the filtered row count."
      note="When the dataset changes, clamp page to the new last page to avoid an empty view.">
      <x-slot:preview>
@php
  $invoices = [
      ['id' => 'INV-001', 'status' => 'Paid', 'amount' => 250],
      ['id' => 'INV-002', 'status' => 'Pending', 'amount' => 150],
      ['id' => 'INV-003', 'status' => 'Paid', 'amount' => 350],
      ['id' => 'INV-004', 'status' => 'Failed', 'amount' => 450],
      ['id' => 'INV-005', 'status' => 'Paid', 'amount' => 550],
      ['id' => 'INV-006', 'status' => 'Pending', 'amount' => 200],
      ['id' => 'INV-007', 'status' => 'Paid', 'amount' => 300],
      ['id' => 'INV-008', 'status' => 'Failed', 'amount' => 120],
  ];
@endphp
<div class="space-y-4" x-data='{
  rows: @json($invoices),
  page: 1,
  perPage: 3,
  get pages() { return Math.max(1, Math.ceil(this.rows.length / this.perPage)); },
  get paged() { return this.rows.slice((this.page - 1) * this.perPage, this.page * this.perPage); }
}'>
  <div class="rounded-xl border border-border">
    <x-ui::table>
      <x-ui::table-header>
        <x-ui::table-row>
          <x-ui::table-head>Invoice</x-ui::table-head>
          <x-ui::table-head>Status</x-ui::table-head>
          <x-ui::table-head class="text-right">Amount</x-ui::table-head>
        </x-ui::table-row>
      </x-ui::table-header>
      <x-ui::table-body>
        <template x-for="row in paged" :key="row.id">
          <x-ui::table-row>
            <x-ui::table-cell class="font-medium" x-text="row.id"></x-ui::table-cell>
            <x-ui::table-cell><x-ui::badge variant="outline" x-text="row.status"></x-ui::badge></x-ui::table-cell>
            <x-ui::table-cell class="text-right tabular-nums" x-text="'$' + row.amount.toFixed(2)"></x-ui::table-cell>
          </x-ui::table-row>
        </template>
      </x-ui::table-body>
    </x-ui::table>
  </div>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <span class="text-sm text-muted-foreground">Page <span x-text="page"></span> of <span x-text="pages"></span></span>
    <div class="flex gap-2">
      <x-ui::button variant="outline" size="sm" x-on:click="page = Math.max(1, page - 1)" x-bind:disabled="page === 1">Previous</x-ui::button>
      <x-ui::button variant="outline" size="sm" x-on:click="page = Math.min(pages, page + 1)" x-bind:disabled="page >= pages">Next</x-ui::button>
    </div>
  </div>
</div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
@php
  $invoices = [
      ['id' => 'INV-001', 'status' => 'Paid', 'amount' => 250],
      ['id' => 'INV-002', 'status' => 'Pending', 'amount' => 150],
      ['id' => 'INV-003', 'status' => 'Paid', 'amount' => 350],
      ['id' => 'INV-004', 'status' => 'Failed', 'amount' => 450],
      ['id' => 'INV-005', 'status' => 'Paid', 'amount' => 550],
      ['id' => 'INV-006', 'status' => 'Pending', 'amount' => 200],
      ['id' => 'INV-007', 'status' => 'Paid', 'amount' => 300],
      ['id' => 'INV-008', 'status' => 'Failed', 'amount' => 120],
  ];
@endphp
<div class="space-y-4" x-data='{
  rows: @json($invoices),
  page: 1,
  perPage: 3,
  get pages() { return Math.max(1, Math.ceil(this.rows.length / this.perPage)); },
  get paged() { return this.rows.slice((this.page - 1) * this.perPage, this.page * this.perPage); }
}'>
  <div class="rounded-xl border border-border">
    <x-ui::table>
      <x-ui::table-header>
        <x-ui::table-row>
          <x-ui::table-head>Invoice</x-ui::table-head>
          <x-ui::table-head>Status</x-ui::table-head>
          <x-ui::table-head class="text-right">Amount</x-ui::table-head>
        </x-ui::table-row>
      </x-ui::table-header>
      <x-ui::table-body>
        <template x-for="row in paged" :key="row.id">
          <x-ui::table-row>
            <x-ui::table-cell class="font-medium" x-text="row.id"></x-ui::table-cell>
            <x-ui::table-cell><x-ui::badge variant="outline" x-text="row.status"></x-ui::badge></x-ui::table-cell>
            <x-ui::table-cell class="text-right tabular-nums" x-text="'$' + row.amount.toFixed(2)"></x-ui::table-cell>
          </x-ui::table-row>
        </template>
      </x-ui::table-body>
    </x-ui::table>
  </div>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <span class="text-sm text-muted-foreground">Page <span x-text="page"></span> of <span x-text="pages"></span></span>
    <div class="flex gap-2">
      <x-ui::button variant="outline" size="sm" x-on:click="page = Math.max(1, page - 1)" x-bind:disabled="page === 1">Previous</x-ui::button>
      <x-ui::button variant="outline" size="sm" x-on:click="page = Math.min(pages, page + 1)" x-bind:disabled="page >= pages">Next</x-ui::button>
    </div>
  </div>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">E. Combined Data Table</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The full pattern combines search, sorting and pagination. Search changes the result set, sorting orders the filtered rows, and pagination shows one page of that result. Changing search or sort resets the page to 1.
    </p>
    <x-playground.example
      title="Search, sort and paginate"
      description="rows holds all records. filtered applies the query and sort. paged slices filtered by page and perPage. sort() and search() reset page."
      note="This is the pattern to copy. Keep all rows in memory only for small datasets.">
      <x-slot:preview>
@php
  $invoices = [
      ['id' => 'INV-001', 'status' => 'Paid', 'email' => 'alice@example.com', 'amount' => 250, 'issued' => '2024-01-12'],
      ['id' => 'INV-002', 'status' => 'Pending', 'email' => 'bob@example.com', 'amount' => 150, 'issued' => '2024-02-03'],
      ['id' => 'INV-003', 'status' => 'Paid', 'email' => 'carol@example.com', 'amount' => 350, 'issued' => '2024-01-28'],
      ['id' => 'INV-004', 'status' => 'Failed', 'email' => 'dan@example.com', 'amount' => 450, 'issued' => '2023-12-19'],
      ['id' => 'INV-005', 'status' => 'Paid', 'email' => 'erin@example.com', 'amount' => 550, 'issued' => '2024-03-01'],
      ['id' => 'INV-006', 'status' => 'Pending', 'email' => 'frank@example.com', 'amount' => 200, 'issued' => '2024-02-14'],
      ['id' => 'INV-007', 'status' => 'Paid', 'email' => 'grace@example.com', 'amount' => 300, 'issued' => '2024-01-05'],
      ['id' => 'INV-008', 'status' => 'Failed', 'email' => 'heidi@example.com', 'amount' => 120, 'issued' => '2024-02-20'],
  ];
@endphp
<div class="space-y-4" x-data='{
  rows: @json($invoices),
  query: "",
  sortKey: "id",
  sortDir: "asc",
  page: 1,
  perPage: 4,
  get filtered() {
    const q = this.query.trim().toLowerCase();
    const rows = this.rows.filter(row => Object.values(row).join(" ").toLowerCase().includes(q));
    return rows.sort((a, b) => {
      const x = a[this.sortKey];
      const y = b[this.sortKey];
      if (typeof x === "number" && typeof y === "number") {
        return this.sortDir === "asc" ? x - y : y - x;
      }
      return this.sortDir === "asc"
        ? String(x).localeCompare(String(y))
        : String(y).localeCompare(String(x));
    });
  },
  get pages() { return Math.max(1, Math.ceil(this.filtered.length / this.perPage)); },
  get paged() { return this.filtered.slice((this.page - 1) * this.perPage, this.page * this.perPage); },
  sort(key) {
    if (this.sortKey === key) this.sortDir = this.sortDir === "asc" ? "desc" : "asc";
    else { this.sortKey = key; this.sortDir = "asc"; }
    this.page = 1;
  },
  search(value) { this.query = value; this.page = 1; },
  reset() { this.query = ""; this.page = 1; }
}'>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <x-ui::input placeholder="Filter invoices..." class="max-w-xs" x-on:input="search($event.target.value)" aria-label="Filter invoices" />
    <div class="flex items-center gap-2">
      <span class="text-sm text-muted-foreground"><span x-text="filtered.length"></span> invoices</span>
      <x-ui::button variant="ghost" size="sm" x-on:click="reset()" x-show="query" x-cloak>Clear</x-ui::button>
    </div>
  </div>

  <div class="rounded-xl border border-border">
    <x-ui::table>
      <x-ui::table-header>
        <x-ui::table-row>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'id' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('id')">
              Invoice
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'id' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'id' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'status' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('status')">
              Status
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'status' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'status' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'email' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('email')">
              Email
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'email' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'email' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head class="text-right" x-bind:aria-sort="sortKey === 'amount' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="ml-auto inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('amount')">
              Amount
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'amount' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'amount' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'issued' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('issued')">
              Issued
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'issued' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'issued' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
        </x-ui::table-row>
      </x-ui::table-header>
      <x-ui::table-body>
        <template x-for="row in paged" :key="row.id">
          <x-ui::table-row>
            <x-ui::table-cell class="font-medium" x-text="row.id"></x-ui::table-cell>
            <x-ui::table-cell>
              <x-ui::badge variant="outline" x-text="row.status"></x-ui::badge>
            </x-ui::table-cell>
            <x-ui::table-cell x-text="row.email"></x-ui::table-cell>
            <x-ui::table-cell class="text-right tabular-nums" x-text="'$' + row.amount.toFixed(2)"></x-ui::table-cell>
            <x-ui::table-cell x-text="row.issued"></x-ui::table-cell>
          </x-ui::table-row>
        </template>
      </x-ui::table-body>
    </x-ui::table>
  </div>

  <div class="flex flex-wrap items-center justify-between gap-3">
    <span class="text-sm text-muted-foreground" x-show="filtered.length > 0">
      Page <span x-text="page"></span> of <span x-text="pages"></span> · <span x-text="filtered.length"></span> results
    </span>
    <p class="text-sm text-muted-foreground" x-show="filtered.length === 0" x-cloak>No invoices match your search.</p>
    <div class="flex gap-2">
      <x-ui::button variant="outline" size="sm" x-on:click="page = Math.max(1, page - 1)" x-bind:disabled="page === 1">Previous</x-ui::button>
      <x-ui::button variant="outline" size="sm" x-on:click="page = Math.min(pages, page + 1)" x-bind:disabled="page >= pages">Next</x-ui::button>
    </div>
  </div>
</div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
@php
  $invoices = [
      ['id' => 'INV-001', 'status' => 'Paid', 'email' => 'alice@example.com', 'amount' => 250, 'issued' => '2024-01-12'],
      ['id' => 'INV-002', 'status' => 'Pending', 'email' => 'bob@example.com', 'amount' => 150, 'issued' => '2024-02-03'],
      ['id' => 'INV-003', 'status' => 'Paid', 'email' => 'carol@example.com', 'amount' => 350, 'issued' => '2024-01-28'],
      ['id' => 'INV-004', 'status' => 'Failed', 'email' => 'dan@example.com', 'amount' => 450, 'issued' => '2023-12-19'],
      ['id' => 'INV-005', 'status' => 'Paid', 'email' => 'erin@example.com', 'amount' => 550, 'issued' => '2024-03-01'],
      ['id' => 'INV-006', 'status' => 'Pending', 'email' => 'frank@example.com', 'amount' => 200, 'issued' => '2024-02-14'],
      ['id' => 'INV-007', 'status' => 'Paid', 'email' => 'grace@example.com', 'amount' => 300, 'issued' => '2024-01-05'],
      ['id' => 'INV-008', 'status' => 'Failed', 'email' => 'heidi@example.com', 'amount' => 120, 'issued' => '2024-02-20'],
  ];
@endphp
<div class="space-y-4" x-data='{
  rows: @json($invoices),
  query: "",
  sortKey: "id",
  sortDir: "asc",
  page: 1,
  perPage: 4,
  get filtered() {
    const q = this.query.trim().toLowerCase();
    const rows = this.rows.filter(row => Object.values(row).join(" ").toLowerCase().includes(q));
    return rows.sort((a, b) => {
      const x = a[this.sortKey];
      const y = b[this.sortKey];
      if (typeof x === "number" && typeof y === "number") {
        return this.sortDir === "asc" ? x - y : y - x;
      }
      return this.sortDir === "asc"
        ? String(x).localeCompare(String(y))
        : String(y).localeCompare(String(x));
    });
  },
  get pages() { return Math.max(1, Math.ceil(this.filtered.length / this.perPage)); },
  get paged() { return this.filtered.slice((this.page - 1) * this.perPage, this.page * this.perPage); },
  sort(key) {
    if (this.sortKey === key) this.sortDir = this.sortDir === "asc" ? "desc" : "asc";
    else { this.sortKey = key; this.sortDir = "asc"; }
    this.page = 1;
  },
  search(value) { this.query = value; this.page = 1; },
  reset() { this.query = ""; this.page = 1; }
}'>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <x-ui::input placeholder="Filter invoices..." class="max-w-xs" x-on:input="search($event.target.value)" aria-label="Filter invoices" />
    <div class="flex items-center gap-2">
      <span class="text-sm text-muted-foreground"><span x-text="filtered.length"></span> invoices</span>
      <x-ui::button variant="ghost" size="sm" x-on:click="reset()" x-show="query" x-cloak>Clear</x-ui::button>
    </div>
  </div>

  <div class="rounded-xl border border-border">
    <x-ui::table>
      <x-ui::table-header>
        <x-ui::table-row>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'id' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('id')">
              Invoice
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'id' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'id' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'status' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('status')">
              Status
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'status' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'status' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'email' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('email')">
              Email
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'email' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'email' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head class="text-right" x-bind:aria-sort="sortKey === 'amount' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="ml-auto inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('amount')">
              Amount
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'amount' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'amount' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'issued' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('issued')">
              Issued
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'issued' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'issued' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
        </x-ui::table-row>
      </x-ui::table-header>
      <x-ui::table-body>
        <template x-for="row in paged" :key="row.id">
          <x-ui::table-row>
            <x-ui::table-cell class="font-medium" x-text="row.id"></x-ui::table-cell>
            <x-ui::table-cell>
              <x-ui::badge variant="outline" x-text="row.status"></x-ui::badge>
            </x-ui::table-cell>
            <x-ui::table-cell x-text="row.email"></x-ui::table-cell>
            <x-ui::table-cell class="text-right tabular-nums" x-text="'$' + row.amount.toFixed(2)"></x-ui::table-cell>
            <x-ui::table-cell x-text="row.issued"></x-ui::table-cell>
          </x-ui::table-row>
        </template>
      </x-ui::table-body>
    </x-ui::table>
  </div>

  <div class="flex flex-wrap items-center justify-between gap-3">
    <span class="text-sm text-muted-foreground" x-show="filtered.length > 0">
      Page <span x-text="page"></span> of <span x-text="pages"></span> · <span x-text="filtered.length"></span> results
    </span>
    <p class="text-sm text-muted-foreground" x-show="filtered.length === 0" x-cloak>No invoices match your search.</p>
    <div class="flex gap-2">
      <x-ui::button variant="outline" size="sm" x-on:click="page = Math.max(1, page - 1)" x-bind:disabled="page === 1">Previous</x-ui::button>
      <x-ui::button variant="outline" size="sm" x-on:click="page = Math.min(pages, page + 1)" x-bind:disabled="page >= pages">Next</x-ui::button>
    </div>
  </div>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">F. Custom Columns</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Data Table columns are defined by the markup, not by a configuration object. Add a Table Head and a matching cell in the row template for each field. Use Badge for statuses and Button for actions.
    </p>
    <x-playground.example
      title="Mixed column types"
      description="Text, number, date, status, email and actions in one table. The row template maps each field to the right presentation."
      note="There is no render function API. Presentation lives in the Blade template, which is the flexible part of this pattern.">
      <x-slot:preview>
@php
  $users = [
      ['id' => 1, 'name' => 'Alice Kovaleva', 'email' => 'alice@example.com', 'role' => 'Admin', 'status' => 'Active', 'joined' => '2024-01-12', 'spend' => 1240],
      ['id' => 2, 'name' => 'Maxim Romanov', 'email' => 'maxim@example.com', 'role' => 'Editor', 'status' => 'Invited', 'joined' => '2024-02-03', 'spend' => 820],
      ['id' => 3, 'name' => 'Sofia Petrova', 'email' => 'sofia@example.com', 'role' => 'Viewer', 'status' => 'Suspended', 'joined' => '2023-12-19', 'spend' => 0],
  ];
@endphp
<div class="space-y-4" x-data='{
  rows: @json($users),
  query: "",
  sortKey: "name",
  sortDir: "asc",
  page: 1,
  perPage: 5,
  get filtered() {
    const q = this.query.trim().toLowerCase();
    const rows = this.rows.filter(row => Object.values(row).join(" ").toLowerCase().includes(q));
    return rows.sort((a, b) => {
      const x = a[this.sortKey];
      const y = b[this.sortKey];
      if (typeof x === "number" && typeof y === "number") {
        return this.sortDir === "asc" ? x - y : y - x;
      }
      return this.sortDir === "asc"
        ? String(x).localeCompare(String(y))
        : String(y).localeCompare(String(x));
    });
  },
  get pages() { return Math.max(1, Math.ceil(this.filtered.length / this.perPage)); },
  get paged() { return this.filtered.slice((this.page - 1) * this.perPage, this.page * this.perPage); },
  sort(key) {
    if (this.sortKey === key) this.sortDir = this.sortDir === "asc" ? "desc" : "asc";
    else { this.sortKey = key; this.sortDir = "asc"; }
    this.page = 1;
  },
  search(value) { this.query = value; this.page = 1; }
}'>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <x-ui::input placeholder="Filter users..." class="max-w-xs" x-on:input="search($event.target.value)" aria-label="Filter users" />
    <span class="text-sm text-muted-foreground"><span x-text="filtered.length"></span> users</span>
  </div>
  <div class="rounded-xl border border-border">
    <x-ui::table>
      <x-ui::table-header>
        <x-ui::table-row>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'name' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('name')">Name
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'name' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'name' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head>Email</x-ui::table-head>
          <x-ui::table-head>Role</x-ui::table-head>
          <x-ui::table-head>Status</x-ui::table-head>
          <x-ui::table-head>Joined</x-ui::table-head>
          <x-ui::table-head class="text-right">Spend</x-ui::table-head>
          <x-ui::table-head class="text-right">Actions</x-ui::table-head>
        </x-ui::table-row>
      </x-ui::table-header>
      <x-ui::table-body>
        <template x-for="row in paged" :key="row.id">
          <x-ui::table-row>
            <x-ui::table-cell class="font-medium" x-text="row.name"></x-ui::table-cell>
            <x-ui::table-cell><a class="text-primary underline-offset-4 hover:underline" x-bind:href="'mailto:' + row.email" x-text="row.email"></a></x-ui::table-cell>
            <x-ui::table-cell x-text="row.role"></x-ui::table-cell>
            <x-ui::table-cell>
              <template x-if="row.status === 'Active'"><x-ui::badge variant="outline" x-text="row.status"></x-ui::badge></template>
              <template x-if="row.status === 'Invited'"><x-ui::badge variant="secondary" x-text="row.status"></x-ui::badge></template>
              <template x-if="row.status === 'Suspended'"><x-ui::badge variant="destructive" x-text="row.status"></x-ui::badge></template>
            </x-ui::table-cell>
            <x-ui::table-cell x-text="row.joined"></x-ui::table-cell>
            <x-ui::table-cell class="text-right tabular-nums" x-text="'$' + row.spend.toLocaleString()"></x-ui::table-cell>
            <x-ui::table-cell class="text-right">
              <div class="flex justify-end gap-1">
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="pencil" /></x-ui::button>
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="trash-2" /></x-ui::button>
              </div>
            </x-ui::table-cell>
          </x-ui::table-row>
        </template>
      </x-ui::table-body>
    </x-ui::table>
  </div>
  <p class="text-sm text-muted-foreground" x-show="filtered.length === 0" x-cloak>No users match your search.</p>
</div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
@php
  $users = [
      ['id' => 1, 'name' => 'Alice Kovaleva', 'email' => 'alice@example.com', 'role' => 'Admin', 'status' => 'Active', 'joined' => '2024-01-12', 'spend' => 1240],
      ['id' => 2, 'name' => 'Maxim Romanov', 'email' => 'maxim@example.com', 'role' => 'Editor', 'status' => 'Invited', 'joined' => '2024-02-03', 'spend' => 820],
      ['id' => 3, 'name' => 'Sofia Petrova', 'email' => 'sofia@example.com', 'role' => 'Viewer', 'status' => 'Suspended', 'joined' => '2023-12-19', 'spend' => 0],
  ];
@endphp
<div class="space-y-4" x-data='{
  rows: @json($users),
  query: "",
  sortKey: "name",
  sortDir: "asc",
  page: 1,
  perPage: 5,
  get filtered() {
    const q = this.query.trim().toLowerCase();
    const rows = this.rows.filter(row => Object.values(row).join(" ").toLowerCase().includes(q));
    return rows.sort((a, b) => {
      const x = a[this.sortKey];
      const y = b[this.sortKey];
      if (typeof x === "number" && typeof y === "number") {
        return this.sortDir === "asc" ? x - y : y - x;
      }
      return this.sortDir === "asc"
        ? String(x).localeCompare(String(y))
        : String(y).localeCompare(String(x));
    });
  },
  get pages() { return Math.max(1, Math.ceil(this.filtered.length / this.perPage)); },
  get paged() { return this.filtered.slice((this.page - 1) * this.perPage, this.page * this.perPage); },
  sort(key) {
    if (this.sortKey === key) this.sortDir = this.sortDir === "asc" ? "desc" : "asc";
    else { this.sortKey = key; this.sortDir = "asc"; }
    this.page = 1;
  },
  search(value) { this.query = value; this.page = 1; }
}'>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <x-ui::input placeholder="Filter users..." class="max-w-xs" x-on:input="search($event.target.value)" aria-label="Filter users" />
    <span class="text-sm text-muted-foreground"><span x-text="filtered.length"></span> users</span>
  </div>
  <div class="rounded-xl border border-border">
    <x-ui::table>
      <x-ui::table-header>
        <x-ui::table-row>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'name' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('name')">Name
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'name' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'name' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head>Email</x-ui::table-head>
          <x-ui::table-head>Role</x-ui::table-head>
          <x-ui::table-head>Status</x-ui::table-head>
          <x-ui::table-head>Joined</x-ui::table-head>
          <x-ui::table-head class="text-right">Spend</x-ui::table-head>
          <x-ui::table-head class="text-right">Actions</x-ui::table-head>
        </x-ui::table-row>
      </x-ui::table-header>
      <x-ui::table-body>
        <template x-for="row in paged" :key="row.id">
          <x-ui::table-row>
            <x-ui::table-cell class="font-medium" x-text="row.name"></x-ui::table-cell>
            <x-ui::table-cell><a class="text-primary underline-offset-4 hover:underline" x-bind:href="'mailto:' + row.email" x-text="row.email"></a></x-ui::table-cell>
            <x-ui::table-cell x-text="row.role"></x-ui::table-cell>
            <x-ui::table-cell>
              <template x-if="row.status === 'Active'"><x-ui::badge variant="outline" x-text="row.status"></x-ui::badge></template>
              <template x-if="row.status === 'Invited'"><x-ui::badge variant="secondary" x-text="row.status"></x-ui::badge></template>
              <template x-if="row.status === 'Suspended'"><x-ui::badge variant="destructive" x-text="row.status"></x-ui::badge></template>
            </x-ui::table-cell>
            <x-ui::table-cell x-text="row.joined"></x-ui::table-cell>
            <x-ui::table-cell class="text-right tabular-nums" x-text="'$' + row.spend.toLocaleString()"></x-ui::table-cell>
            <x-ui::table-cell class="text-right">
              <div class="flex justify-end gap-1">
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="pencil" /></x-ui::button>
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="trash-2" /></x-ui::button>
              </div>
            </x-ui::table-cell>
          </x-ui::table-row>
        </template>
      </x-ui::table-body>
    </x-ui::table>
  </div>
  <p class="text-sm text-muted-foreground" x-show="filtered.length === 0" x-cloak>No users match your search.</p>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">G. Empty State</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      An empty table needs a clear message. The same message covers a dataset with no rows and a search with no matches. A reset button returns the user to the full list.
    </p>
    <x-playground.example
      title="No data and no matches"
      description="rows starts empty for the first table. The second table has rows but the initial query does not match any of them, so the empty message shows immediately."
      note="Keep the empty message inside the table container or directly below it so the layout stays stable.">
      <x-slot:preview>
<div class="grid gap-6 lg:grid-cols-2">
  <div class="space-y-3">
    <p class="text-sm font-medium text-foreground">No rows at all</p>
    <div class="rounded-xl border border-border">
      <x-ui::table>
        <x-ui::table-header>
          <x-ui::table-row>
            <x-ui::table-head>Invoice</x-ui::table-head>
            <x-ui::table-head>Status</x-ui::table-head>
          </x-ui::table-row>
        </x-ui::table-header>
        <x-ui::table-body>
          <x-ui::table-row>
            <x-ui::table-cell colspan="2" class="py-8 text-center text-muted-foreground">No invoices yet.</x-ui::table-cell>
          </x-ui::table-row>
        </x-ui::table-body>
      </x-ui::table>
    </div>
  </div>
  <div class="space-y-3" x-data='{
    rows: @json([['id' => 'INV-001', 'status' => 'Paid']]),
    query: "zzz",
    get filtered() {
      const q = this.query.toLowerCase();
      return this.rows.filter(row => Object.values(row).join(" ").toLowerCase().includes(q));
    }
  }'>
    <p class="text-sm font-medium text-foreground">No search matches</p>
    <div class="rounded-xl border border-border">
      <x-ui::table>
        <x-ui::table-header>
          <x-ui::table-row>
            <x-ui::table-head>Invoice</x-ui::table-head>
            <x-ui::table-head>Status</x-ui::table-head>
          </x-ui::table-row>
        </x-ui::table-header>
        <x-ui::table-body>
          <template x-for="row in filtered" :key="row.id">
            <x-ui::table-row>
              <x-ui::table-cell class="font-medium" x-text="row.id"></x-ui::table-cell>
              <x-ui::table-cell x-text="row.status"></x-ui::table-cell>
            </x-ui::table-row>
          </template>
        </x-ui::table-body>
      </x-ui::table>
    </div>
    <p class="text-sm text-muted-foreground" x-show="filtered.length === 0" x-cloak>
      No invoices match your search.
      <button type="button" class="ml-1 text-primary underline-offset-4 hover:underline" x-on:click="query = ''">Clear search</button>
    </p>
  </div>
</div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
<div class="grid gap-6 lg:grid-cols-2">
  <div class="space-y-3">
    <p class="text-sm font-medium text-foreground">No rows at all</p>
    <div class="rounded-xl border border-border">
      <x-ui::table>
        <x-ui::table-header>
          <x-ui::table-row>
            <x-ui::table-head>Invoice</x-ui::table-head>
            <x-ui::table-head>Status</x-ui::table-head>
          </x-ui::table-row>
        </x-ui::table-header>
        <x-ui::table-body>
          <x-ui::table-row>
            <x-ui::table-cell colspan="2" class="py-8 text-center text-muted-foreground">No invoices yet.</x-ui::table-cell>
          </x-ui::table-row>
        </x-ui::table-body>
      </x-ui::table>
    </div>
  </div>
  <div class="space-y-3" x-data='{
    rows: @json([['id' => 'INV-001', 'status' => 'Paid']]),
    query: "zzz",
    get filtered() {
      const q = this.query.toLowerCase();
      return this.rows.filter(row => Object.values(row).join(" ").toLowerCase().includes(q));
    }
  }'>
    <p class="text-sm font-medium text-foreground">No search matches</p>
    <div class="rounded-xl border border-border">
      <x-ui::table>
        <x-ui::table-header>
          <x-ui::table-row>
            <x-ui::table-head>Invoice</x-ui::table-head>
            <x-ui::table-head>Status</x-ui::table-head>
          </x-ui::table-row>
        </x-ui::table-header>
        <x-ui::table-body>
          <template x-for="row in filtered" :key="row.id">
            <x-ui::table-row>
              <x-ui::table-cell class="font-medium" x-text="row.id"></x-ui::table-cell>
              <x-ui::table-cell x-text="row.status"></x-ui::table-cell>
            </x-ui::table-row>
          </template>
        </x-ui::table-body>
      </x-ui::table>
    </div>
    <p class="text-sm text-muted-foreground" x-show="filtered.length === 0" x-cloak>
      No invoices match your search.
      <button type="button" class="ml-1 text-primary underline-offset-4 hover:underline" x-on:click="query = ''">Clear search</button>
    </p>
  </div>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">H. Large Dataset</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      A larger in-memory dataset shows why pagination and sorting matter. The table below generates 60 user rows and keeps the same pattern as example E.
    </p>
    <x-playground.example
      title="Generated users"
      description="The PHP loop builds 60 rows. Alpine filters, sorts and paginates them without a server round trip."
      note="For more than a few hundred rows, move search, sorting and pagination to the server.">
      <x-slot:preview>
@php
  $names = ['Alice Kovaleva', 'Maxim Romanov', 'Sofia Petrova', 'Daniel Orlov', 'Elena Smirnova', 'Ivan Volkov'];
  $roles = ['Admin', 'Editor', 'Viewer', 'Support'];
  $statuses = ['Active', 'Invited', 'Suspended'];
  $users = [];
  for ($i = 1; $i <= 60; $i++) {
      $name = $names[($i - 1) % count($names)];
      $users[] = [
          'id' => $i,
          'name' => $name,
          'email' => strtolower(str_replace(' ', '.', $name)) . $i . '@example.com',
          'role' => $roles[$i % count($roles)],
          'status' => $statuses[$i % count($statuses)],
          'joined' => sprintf('2024-%02d-%02d', (($i - 1) % 12) + 1, (($i - 1) % 28) + 1),
          'spend' => 100 + (($i * 37) % 9000),
      ];
  }
@endphp
<div class="space-y-4" x-data='{
  rows: @json($users),
  query: "",
  sortKey: "id",
  sortDir: "asc",
  page: 1,
  perPage: 8,
  get filtered() {
    const q = this.query.trim().toLowerCase();
    const rows = this.rows.filter(row => Object.values(row).join(" ").toLowerCase().includes(q));
    return rows.sort((a, b) => {
      const x = a[this.sortKey];
      const y = b[this.sortKey];
      if (typeof x === "number" && typeof y === "number") {
        return this.sortDir === "asc" ? x - y : y - x;
      }
      return this.sortDir === "asc"
        ? String(x).localeCompare(String(y))
        : String(y).localeCompare(String(x));
    });
  },
  get pages() { return Math.max(1, Math.ceil(this.filtered.length / this.perPage)); },
  get paged() { return this.filtered.slice((this.page - 1) * this.perPage, this.page * this.perPage); },
  sort(key) {
    if (this.sortKey === key) this.sortDir = this.sortDir === "asc" ? "desc" : "asc";
    else { this.sortKey = key; this.sortDir = "asc"; }
    this.page = 1;
  },
  search(value) { this.query = value; this.page = 1; },
  reset() { this.query = ""; this.page = 1; }
}'>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <x-ui::input placeholder="Filter users..." class="max-w-xs" x-on:input="search($event.target.value)" aria-label="Filter users" />
    <div class="flex items-center gap-2">
      <span class="text-sm text-muted-foreground"><span x-text="filtered.length"></span> users</span>
      <x-ui::button variant="ghost" size="sm" x-on:click="reset()" x-show="query" x-cloak>Clear</x-ui::button>
    </div>
  </div>
  <div class="rounded-xl border border-border">
    <x-ui::table>
      <x-ui::table-header>
        <x-ui::table-row>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'name' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('name')">Name
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'name' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'name' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head>Email</x-ui::table-head>
          <x-ui::table-head>Role</x-ui::table-head>
          <x-ui::table-head>Status</x-ui::table-head>
          <x-ui::table-head>Joined</x-ui::table-head>
          <x-ui::table-head class="text-right">Spend</x-ui::table-head>
        </x-ui::table-row>
      </x-ui::table-header>
      <x-ui::table-body>
        <template x-for="row in paged" :key="row.id">
          <x-ui::table-row>
            <x-ui::table-cell class="font-medium" x-text="row.name"></x-ui::table-cell>
            <x-ui::table-cell x-text="row.email"></x-ui::table-cell>
            <x-ui::table-cell x-text="row.role"></x-ui::table-cell>
            <x-ui::table-cell>
              <template x-if="row.status === 'Active'"><x-ui::badge variant="outline" x-text="row.status"></x-ui::badge></template>
              <template x-if="row.status === 'Invited'"><x-ui::badge variant="secondary" x-text="row.status"></x-ui::badge></template>
              <template x-if="row.status === 'Suspended'"><x-ui::badge variant="destructive" x-text="row.status"></x-ui::badge></template>
            </x-ui::table-cell>
            <x-ui::table-cell x-text="row.joined"></x-ui::table-cell>
            <x-ui::table-cell class="text-right tabular-nums" x-text="'$' + row.spend.toLocaleString()"></x-ui::table-cell>
          </x-ui::table-row>
        </template>
      </x-ui::table-body>
    </x-ui::table>
  </div>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <span class="text-sm text-muted-foreground" x-show="filtered.length > 0">
      Page <span x-text="page"></span> of <span x-text="pages"></span> · <span x-text="filtered.length"></span> users
    </span>
    <p class="text-sm text-muted-foreground" x-show="filtered.length === 0" x-cloak>No users match your search.</p>
    <div class="flex gap-2">
      <x-ui::button variant="outline" size="sm" x-on:click="page = Math.max(1, page - 1)" x-bind:disabled="page === 1">Previous</x-ui::button>
      <x-ui::button variant="outline" size="sm" x-on:click="page = Math.min(pages, page + 1)" x-bind:disabled="page >= pages">Next</x-ui::button>
    </div>
  </div>
</div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
@php
  $names = ['Alice Kovaleva', 'Maxim Romanov', 'Sofia Petrova', 'Daniel Orlov', 'Elena Smirnova', 'Ivan Volkov'];
  $roles = ['Admin', 'Editor', 'Viewer', 'Support'];
  $statuses = ['Active', 'Invited', 'Suspended'];
  $users = [];
  for ($i = 1; $i <= 60; $i++) {
      $name = $names[($i - 1) % count($names)];
      $users[] = [
          'id' => $i,
          'name' => $name,
          'email' => strtolower(str_replace(' ', '.', $name)) . $i . '@example.com',
          'role' => $roles[$i % count($roles)],
          'status' => $statuses[$i % count($statuses)],
          'joined' => sprintf('2024-%02d-%02d', (($i - 1) % 12) + 1, (($i - 1) % 28) + 1),
          'spend' => 100 + (($i * 37) % 9000),
      ];
  }
@endphp
<div class="space-y-4" x-data='{
  rows: @json($users),
  query: "",
  sortKey: "id",
  sortDir: "asc",
  page: 1,
  perPage: 8,
  get filtered() {
    const q = this.query.trim().toLowerCase();
    const rows = this.rows.filter(row => Object.values(row).join(" ").toLowerCase().includes(q));
    return rows.sort((a, b) => {
      const x = a[this.sortKey];
      const y = b[this.sortKey];
      if (typeof x === "number" && typeof y === "number") {
        return this.sortDir === "asc" ? x - y : y - x;
      }
      return this.sortDir === "asc"
        ? String(x).localeCompare(String(y))
        : String(y).localeCompare(String(x));
    });
  },
  get pages() { return Math.max(1, Math.ceil(this.filtered.length / this.perPage)); },
  get paged() { return this.filtered.slice((this.page - 1) * this.perPage, this.page * this.perPage); },
  sort(key) {
    if (this.sortKey === key) this.sortDir = this.sortDir === "asc" ? "desc" : "asc";
    else { this.sortKey = key; this.sortDir = "asc"; }
    this.page = 1;
  },
  search(value) { this.query = value; this.page = 1; },
  reset() { this.query = ""; this.page = 1; }
}'>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <x-ui::input placeholder="Filter users..." class="max-w-xs" x-on:input="search($event.target.value)" aria-label="Filter users" />
    <div class="flex items-center gap-2">
      <span class="text-sm text-muted-foreground"><span x-text="filtered.length"></span> users</span>
      <x-ui::button variant="ghost" size="sm" x-on:click="reset()" x-show="query" x-cloak>Clear</x-ui::button>
    </div>
  </div>
  <div class="rounded-xl border border-border">
    <x-ui::table>
      <x-ui::table-header>
        <x-ui::table-row>
          <x-ui::table-head x-bind:aria-sort="sortKey === 'name' ? (sortDir === 'asc' ? 'ascending' : 'descending') : 'none'">
            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-foreground" x-on:click="sort('name')">Name
              <x-ui::icon name="arrow-up" class="size-3" x-cloak x-show="sortKey === 'name' && sortDir === 'asc'" />
              <x-ui::icon name="arrow-down" class="size-3" x-cloak x-show="sortKey === 'name' && sortDir === 'desc'" />
            </button>
          </x-ui::table-head>
          <x-ui::table-head>Email</x-ui::table-head>
          <x-ui::table-head>Role</x-ui::table-head>
          <x-ui::table-head>Status</x-ui::table-head>
          <x-ui::table-head>Joined</x-ui::table-head>
          <x-ui::table-head class="text-right">Spend</x-ui::table-head>
        </x-ui::table-row>
      </x-ui::table-header>
      <x-ui::table-body>
        <template x-for="row in paged" :key="row.id">
          <x-ui::table-row>
            <x-ui::table-cell class="font-medium" x-text="row.name"></x-ui::table-cell>
            <x-ui::table-cell x-text="row.email"></x-ui::table-cell>
            <x-ui::table-cell x-text="row.role"></x-ui::table-cell>
            <x-ui::table-cell>
              <template x-if="row.status === 'Active'"><x-ui::badge variant="outline" x-text="row.status"></x-ui::badge></template>
              <template x-if="row.status === 'Invited'"><x-ui::badge variant="secondary" x-text="row.status"></x-ui::badge></template>
              <template x-if="row.status === 'Suspended'"><x-ui::badge variant="destructive" x-text="row.status"></x-ui::badge></template>
            </x-ui::table-cell>
            <x-ui::table-cell x-text="row.joined"></x-ui::table-cell>
            <x-ui::table-cell class="text-right tabular-nums" x-text="'$' + row.spend.toLocaleString()"></x-ui::table-cell>
          </x-ui::table-row>
        </template>
      </x-ui::table-body>
    </x-ui::table>
  </div>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <span class="text-sm text-muted-foreground" x-show="filtered.length > 0">
      Page <span x-text="page"></span> of <span x-text="pages"></span> · <span x-text="filtered.length"></span> users
    </span>
    <p class="text-sm text-muted-foreground" x-show="filtered.length === 0" x-cloak>No users match your search.</p>
    <div class="flex gap-2">
      <x-ui::button variant="outline" size="sm" x-on:click="page = Math.max(1, page - 1)" x-bind:disabled="page === 1">Previous</x-ui::button>
      <x-ui::button variant="outline" size="sm" x-on:click="page = Math.min(pages, page + 1)" x-bind:disabled="page >= pages">Next</x-ui::button>
    </div>
  </div>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">How to connect your own data</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Build the rows in PHP, pass them to Blade, and let Alpine derive the view. The example keeps the data in a PHP array and encodes it with @@json inside x-data.
    </p>
    <x-playground.example
      title="PHP array to Alpine rows"
      description="The PHP array becomes the rows value. Each key becomes a field you can sort or search."
      note="For server-rendered data, skip Alpine and render rows directly in Table Body.">
      <x-slot:preview>
@php
  $orders = [
      ['id' => 'ORD-1001', 'customer' => 'Acme Ltd', 'total' => 1299.00, 'status' => 'Paid'],
      ['id' => 'ORD-1002', 'customer' => 'Globex', 'total' => 49.50, 'status' => 'Pending'],
      ['id' => 'ORD-1003', 'customer' => 'Initech', 'total' => 899.00, 'status' => 'Paid'],
  ];
@endphp
<div class="space-y-4" x-data='{
  rows: @json($orders),
  query: "",
  sortKey: "id",
  sortDir: "asc",
  page: 1,
  perPage: 5,
  get filtered() {
    const q = this.query.toLowerCase();
    const rows = this.rows.filter(row => Object.values(row).join(" ").toLowerCase().includes(q));
    return rows.sort((a, b) => {
      const x = a[this.sortKey];
      const y = b[this.sortKey];
      if (typeof x === "number" && typeof y === "number") {
        return this.sortDir === "asc" ? x - y : y - x;
      }
      return this.sortDir === "asc"
        ? String(x).localeCompare(String(y))
        : String(y).localeCompare(String(x));
    });
  },
  get pages() { return Math.max(1, Math.ceil(this.filtered.length / this.perPage)); },
  get paged() { return this.filtered.slice((this.page - 1) * this.perPage, this.page * this.perPage); },
  sort(key) {
    if (this.sortKey === key) this.sortDir = this.sortDir === "asc" ? "desc" : "asc";
    else { this.sortKey = key; this.sortDir = "asc"; }
    this.page = 1;
  },
  search(value) { this.query = value; this.page = 1; }
}'>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <x-ui::input placeholder="Filter orders..." class="max-w-xs" x-on:input="search($event.target.value)" aria-label="Filter orders" />
    <span class="text-sm text-muted-foreground"><span x-text="filtered.length"></span> orders</span>
  </div>
  <div class="rounded-xl border border-border">
    <x-ui::table>
      <x-ui::table-header>
        <x-ui::table-row>
          <x-ui::table-head>Order</x-ui::table-head>
          <x-ui::table-head>Customer</x-ui::table-head>
          <x-ui::table-head>Status</x-ui::table-head>
          <x-ui::table-head class="text-right">Total</x-ui::table-head>
        </x-ui::table-row>
      </x-ui::table-header>
      <x-ui::table-body>
        <template x-for="row in paged" :key="row.id">
          <x-ui::table-row>
            <x-ui::table-cell class="font-medium" x-text="row.id"></x-ui::table-cell>
            <x-ui::table-cell x-text="row.customer"></x-ui::table-cell>
            <x-ui::table-cell><x-ui::badge variant="outline" x-text="row.status"></x-ui::badge></x-ui::table-cell>
            <x-ui::table-cell class="text-right tabular-nums" x-text="'$' + row.total.toFixed(2)"></x-ui::table-cell>
          </x-ui::table-row>
        </template>
      </x-ui::table-body>
    </x-ui::table>
  </div>
</div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
@php
  $orders = [
      ['id' => 'ORD-1001', 'customer' => 'Acme Ltd', 'total' => 1299.00, 'status' => 'Paid'],
      ['id' => 'ORD-1002', 'customer' => 'Globex', 'total' => 49.50, 'status' => 'Pending'],
      ['id' => 'ORD-1003', 'customer' => 'Initech', 'total' => 899.00, 'status' => 'Paid'],
  ];
@endphp
<div class="space-y-4" x-data='{
  rows: @json($orders),
  query: "",
  sortKey: "id",
  sortDir: "asc",
  page: 1,
  perPage: 5,
  get filtered() {
    const q = this.query.toLowerCase();
    const rows = this.rows.filter(row => Object.values(row).join(" ").toLowerCase().includes(q));
    return rows.sort((a, b) => {
      const x = a[this.sortKey];
      const y = b[this.sortKey];
      if (typeof x === "number" && typeof y === "number") {
        return this.sortDir === "asc" ? x - y : y - x;
      }
      return this.sortDir === "asc"
        ? String(x).localeCompare(String(y))
        : String(y).localeCompare(String(x));
    });
  },
  get pages() { return Math.max(1, Math.ceil(this.filtered.length / this.perPage)); },
  get paged() { return this.filtered.slice((this.page - 1) * this.perPage, this.page * this.perPage); },
  sort(key) {
    if (this.sortKey === key) this.sortDir = this.sortDir === "asc" ? "desc" : "asc";
    else { this.sortKey = key; this.sortDir = "asc"; }
    this.page = 1;
  },
  search(value) { this.query = value; this.page = 1; }
}'>
  <div class="flex flex-wrap items-center justify-between gap-3">
    <x-ui::input placeholder="Filter orders..." class="max-w-xs" x-on:input="search($event.target.value)" aria-label="Filter orders" />
    <span class="text-sm text-muted-foreground"><span x-text="filtered.length"></span> orders</span>
  </div>
  <div class="rounded-xl border border-border">
    <x-ui::table>
      <x-ui::table-header>
        <x-ui::table-row>
          <x-ui::table-head>Order</x-ui::table-head>
          <x-ui::table-head>Customer</x-ui::table-head>
          <x-ui::table-head>Status</x-ui::table-head>
          <x-ui::table-head class="text-right">Total</x-ui::table-head>
        </x-ui::table-row>
      </x-ui::table-header>
      <x-ui::table-body>
        <template x-for="row in paged" :key="row.id">
          <x-ui::table-row>
            <x-ui::table-cell class="font-medium" x-text="row.id"></x-ui::table-cell>
            <x-ui::table-cell x-text="row.customer"></x-ui::table-cell>
            <x-ui::table-cell><x-ui::badge variant="outline" x-text="row.status"></x-ui::badge></x-ui::table-cell>
            <x-ui::table-cell class="text-right tabular-nums" x-text="'$' + row.total.toFixed(2)"></x-ui::table-cell>
          </x-ui::table-row>
        </template>
      </x-ui::table-body>
    </x-ui::table>
  </div>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">How to add a column</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <p>
        Add the field to every row in the PHP array, then add a Table Head and a matching Table Cell in the row template. If the column should be sortable, add a sort button in the header and make sure the sort function can compare the field type. Presentation stays in Blade, so you can format values however you need.
      </p>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">Statuses and actions</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <p>
        Statuses work best as Badge components inside a Table Cell. Actions work best as Button components in a right-aligned cell. Keep actions out of the search text only if needed; by default every field, including status, is searchable.
      </p>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">Using Data Table with WordPress and Sage</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <p>
        In a Sage theme, prepare the rows in PHP and pass them to the Blade view. The example below shows the shape of the data; the rendering code is the same as example E.
      </p>
    </div>
    <x-playground.example
      title="Prepare rows in PHP"
      description="Map WordPress objects to plain arrays with the fields the table needs. Keep formatting in Blade."
      note="This is a pattern, not a component API. Adapt the query to your post type and permissions.">
      <x-slot:preview>
        <div class="rounded-xl border border-border bg-muted/30 p-4 font-mono text-xs leading-relaxed text-muted-foreground">
          // In a controller or view composer:<br>
          // $rows = collect(get_posts([...]))-&gt;map(fn ($post) =&gt; [<br>
          // &nbsp;&nbsp;'id' =&gt; $post-&gt;ID,<br>
          // &nbsp;&nbsp;'title' =&gt; $post-&gt;post_title,<br>
          // &nbsp;&nbsp;'status' =&gt; get_post_status($post),<br>
          // &nbsp;&nbsp;'modified' =&gt; get_the_modified_date('Y-m-d', $post),<br>
          // ])-&gt;all();<br>
          // return view('template', ['rows' => $rows]);
        </div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
        <div class="rounded-xl border border-border bg-muted/30 p-4 font-mono text-xs leading-relaxed text-muted-foreground">
          // In a controller or view composer:<br>
          // $rows = collect(get_posts([...]))-&gt;map(fn ($post) =&gt; [<br>
          // &nbsp;&nbsp;'id' =&gt; $post-&gt;ID,<br>
          // &nbsp;&nbsp;'title' =&gt; $post-&gt;post_title,<br>
          // &nbsp;&nbsp;'status' =&gt; get_post_status($post),<br>
          // &nbsp;&nbsp;'modified' =&gt; get_the_modified_date('Y-m-d', $post),<br>
          // ])-&gt;all();<br>
          // return view('template', ['rows' => $rows]);
        </div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">Limitations of this pattern</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <ul class="list-disc space-y-1 pl-5">
        <li>Client-side only: all rows live in memory.</li>
        <li>No server-side sorting, filtering or pagination.</li>
        <li>No per-column filters, only one global search field.</li>
        <li>No row selection or bulk actions.</li>
        <li>No column visibility toggles.</li>
        <li>No virtual scrolling for very large lists.</li>
        <li>Sort compares numbers numerically and everything else as text. ISO dates sort correctly as text.</li>
        <li>State is not persisted across reloads.</li>
      </ul>
    </div>
  </section>

  @include('playground.partials.api', [
    'title' => 'Data Table pattern',
    'description' => 'client-side filtering, sorting and pagination built on Table and Alpine.js; there is no Data Table component.',
    'props' => [
      ['rows', 'array', '[]', 'Array of associative arrays. Each key is a field name used for search, sort and display.'],
      ['query', 'string', '""', 'Current search text. Compared case-insensitively against all fields.'],
      ['sortKey', 'string', 'first field', 'Field used for sorting.'],
      ['sortDir', 'string', 'asc', 'asc or desc.'],
      ['page', 'number', '1', 'Current page, starting at 1.'],
      ['perPage', 'number', '10', 'Rows per page.'],
      ['filtered', 'getter', '—', 'Rows matching query, sorted by sortKey and sortDir.'],
      ['pages', 'getter', '—', 'Total page count derived from filtered length.'],
      ['paged', 'getter', '—', 'Rows for the current page.'],
    ],
    'events' => [],
    'slots' => [],
    'notes' => '<p>There is no <code>x-ui::data-table</code> component. The pattern uses <code>x-ui::table</code> plus Alpine state: store rows in <code>x-data</code>, derive <code>filtered</code>, <code>pages</code> and <code>paged</code> with getters, and render rows with <code>x-for</code>. Column sorting is triggered by buttons in Table Head; pagination buttons update <code>page</code>.</p>
      <p class="mt-2">Accessibility: keep header cells as <code>th</code>, data cells as <code>td</code>, and make sort controls real buttons with <code>aria-sort</code> on the header. Announce result counts with a live region if needed. Pagination buttons should be disabled at the boundaries, as in the example.</p>
      <p class="mt-2">Limitations: the example is client-side only and keeps all rows in memory. It does not persist state, handle very large datasets or provide keyboard shortcuts beyond native controls. For server-side data, render rows directly and use links or forms for pagination.</p>',
  ])
</div>