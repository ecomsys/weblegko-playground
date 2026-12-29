@php
$c = app(\App\Content\ContentRepository::class)->demo('data-table')
@endphp
<div class="space-y-10">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h21'] !!}</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <p>{!! $c['prose']['p2'] !!}</p>
      <p>{!! $c['prose']['p3'] !!}</p>
      <p>{!! $c['prose']['p4'] !!}</p>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h22'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p5'] !!}</p>
    <x-playground.example
  id="static-invoice-table"
  :title="$c['examples']['static-invoice-table']['title']"
  :description="$c['examples']['static-invoice-table']['description'] ?? null"
  :note="$c['examples']['static-invoice-table']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h23'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p6'] !!}</p>
    <x-playground.example
  id="search-across-all-fields"
  :title="$c['examples']['search-across-all-fields']['title']"
  :description="$c['examples']['search-across-all-fields']['description'] ?? null"
  :note="$c['examples']['search-across-all-fields']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h24'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p7'] !!}</p>
    <x-playground.example
  id="sort-by-column"
  :title="$c['examples']['sort-by-column']['title']"
  :description="$c['examples']['sort-by-column']['description'] ?? null"
  :note="$c['examples']['sort-by-column']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h25'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p8'] !!}</p>
    <x-playground.example
  id="page-through-rows"
  :title="$c['examples']['page-through-rows']['title']"
  :description="$c['examples']['page-through-rows']['description'] ?? null"
  :note="$c['examples']['page-through-rows']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h26'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p9'] !!}</p>
    <x-playground.example
  id="search-sort-and-paginate"
  :title="$c['examples']['search-sort-and-paginate']['title']"
  :description="$c['examples']['search-sort-and-paginate']['description'] ?? null"
  :note="$c['examples']['search-sort-and-paginate']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h27'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p10'] !!}</p>
    <x-playground.example
  id="mixed-column-types"
  :title="$c['examples']['mixed-column-types']['title']"
  :description="$c['examples']['mixed-column-types']['description'] ?? null"
  :note="$c['examples']['mixed-column-types']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h28'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p11'] !!}</p>
    <x-playground.example
  id="no-data-and-no-matches"
  :title="$c['examples']['no-data-and-no-matches']['title']"
  :description="$c['examples']['no-data-and-no-matches']['description'] ?? null"
  :note="$c['examples']['no-data-and-no-matches']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h29'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p12'] !!}</p>
    <x-playground.example
  id="generated-users"
  :title="$c['examples']['generated-users']['title']"
  :description="$c['examples']['generated-users']['description'] ?? null"
  :note="$c['examples']['generated-users']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h210'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p13'] !!}</p>
    <x-playground.example
  id="php-array-to-alpine-rows"
  :title="$c['examples']['php-array-to-alpine-rows']['title']"
  :description="$c['examples']['php-array-to-alpine-rows']['description'] ?? null"
  :note="$c['examples']['php-array-to-alpine-rows']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h211'] !!}</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <p>{!! $c['prose']['p14'] !!}</p>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h212'] !!}</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <p>{!! $c['prose']['p15'] !!}</p>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h213'] !!}</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <p>{!! $c['prose']['p16'] !!}</p>
    </div>
    <x-playground.example
  id="prepare-rows-in-php"
  :title="$c['examples']['prepare-rows-in-php']['title']"
  :description="$c['examples']['prepare-rows-in-php']['description'] ?? null"
  :note="$c['examples']['prepare-rows-in-php']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h214'] !!}</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <ul class="list-disc space-y-1 pl-5">
        <li>{!! $c['prose']['li1'] !!}</li>
        <li>{!! $c['prose']['li2'] !!}</li>
        <li>{!! $c['prose']['li3'] !!}</li>
        <li>{!! $c['prose']['li4'] !!}</li>
        <li>{!! $c['prose']['li5'] !!}</li>
        <li>{!! $c['prose']['li6'] !!}</li>
        <li>{!! $c['prose']['li7'] !!}</li>
        <li>{!! $c['prose']['li8'] !!}</li>
      </ul>
    </div>
  </section>

  @include('playground.partials.api', [
  'demo' => 'data-table',
  'title' => 'Data Table pattern',
  'props' => [
    ['class', 'string', '—'],
    ['rows', 'array', '[]'],
    ['query', 'string', '""'],
    ['sortKey', 'string', 'first field'],
    ['sortDir', 'string', 'asc'],
    ['page', 'number', '1'],
    ['perPage', 'number', '10'],
    ['filtered', 'getter', '—'],
    ['pages', 'getter', '—'],
    ['paged', 'getter', '—'],
  ],
  'events' => [
  ],
  'slots' => [
  ],
])
</div>