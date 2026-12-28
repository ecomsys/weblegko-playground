@php
$c = app(\App\Content\ContentRepository::class)->demo('table')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-table"
  :title="$c['examples']['basic-table']['title']"
  :description="$c['examples']['basic-table']['description'] ?? null"
  :note="$c['examples']['basic-table']['note'] ?? null"
>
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
  id="wide-table-and-caption"
  :title="$c['examples']['wide-table-and-caption']['title']"
  :description="$c['examples']['wide-table-and-caption']['description'] ?? null"
  :note="$c['examples']['wide-table-and-caption']['note'] ?? null"
>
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
  'demo' => 'table',
  'title' => 'x-ui::table',
  'props' => [
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
