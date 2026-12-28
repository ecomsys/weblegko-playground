@php
$c = app(\App\Content\ContentRepository::class)->demo('chart')
@endphp
@php
  $barData = [
      ['label' => 'Jan', 'values' => ['desktop' => 186, 'mobile' => 80]],
      ['label' => 'Feb', 'values' => ['desktop' => 305, 'mobile' => 200]],
      ['label' => 'Mar', 'values' => ['desktop' => 237, 'mobile' => 120]],
      ['label' => 'Apr', 'values' => ['desktop' => 73, 'mobile' => 190]],
      ['label' => 'May', 'values' => ['desktop' => 209, 'mobile' => 130]],
      ['label' => 'Jun', 'values' => ['desktop' => 214, 'mobile' => 240]],
  ];
  $barConfig = [
      'desktop' => ['label' => 'Desktop', 'color' => 'var(--chart-2)'],
      'mobile' => ['label' => 'Mobile', 'color' => 'var(--chart-4)'],
  ];

  $hbarData = [
      ['label' => 'Design system documentation', 'values' => ['score' => 92]],
      ['label' => 'Component API consistency', 'values' => ['score' => 84]],
      ['label' => 'Accessibility coverage', 'values' => ['score' => 76]],
      ['label' => 'Mobile interaction quality', 'values' => ['score' => 68]],
      ['label' => 'Visual regression tests', 'values' => ['score' => 55]],
  ];
  $hbarConfig = [
      'score' => ['label' => 'Score', 'color' => 'var(--chart-3)'],
  ];

  $lineData = [
      ['label' => 'Mon', 'values' => ['api' => 120, 'web' => 90, 'mobile' => 60]],
      ['label' => 'Tue', 'values' => ['api' => 145, 'web' => 110, 'mobile' => 75]],
      ['label' => 'Wed', 'values' => ['api' => 132, 'web' => 125, 'mobile' => 82]],
      ['label' => 'Thu', 'values' => ['api' => 170, 'web' => 118, 'mobile' => 91]],
      ['label' => 'Fri', 'values' => ['api' => 160, 'web' => 138, 'mobile' => 98]],
      ['label' => 'Sat', 'values' => ['api' => 95, 'web' => 70, 'mobile' => 54]],
      ['label' => 'Sun', 'values' => ['api' => 88, 'web' => 65, 'mobile' => 48]],
  ];
  $lineConfig = [
      'api' => ['label' => 'API requests', 'color' => 'var(--chart-2)'],
      'web' => ['label' => 'Web sessions', 'color' => 'var(--chart-3)'],
      'mobile' => ['label' => 'Mobile sessions', 'color' => 'var(--chart-5)'],
  ];

  $areaData = [
      ['label' => 'Q1', 'values' => ['revenue' => 42, 'cost' => 28]],
      ['label' => 'Q2', 'values' => ['revenue' => 58, 'cost' => 34]],
      ['label' => 'Q3', 'values' => ['revenue' => 51, 'cost' => 31]],
      ['label' => 'Q4', 'values' => ['revenue' => 76, 'cost' => 40]],
  ];
  $areaConfig = [
      'revenue' => ['label' => 'Revenue', 'color' => 'var(--chart-2)', 'fillOpacity' => 0.22],
      'cost' => ['label' => 'Cost', 'color' => 'var(--chart-4)', 'fillOpacity' => 0.16],
  ];

  $pieData = [
      ['label' => 'Desktop', 'value' => 48, 'color' => 'var(--chart-2)'],
      ['label' => 'Mobile', 'value' => 32, 'color' => 'var(--chart-4)'],
      ['label' => 'Tablet', 'value' => 14, 'color' => 'var(--chart-3)'],
      ['label' => 'Other', 'value' => 6, 'color' => 'var(--chart-5)'],
  ];

  $donutData = [
      ['label' => 'Completed', 'value' => 64, 'color' => 'var(--chart-2)'],
      ['label' => 'In progress', 'value' => 21, 'color' => 'var(--chart-3)'],
      ['label' => 'Blocked', 'value' => 9, 'color' => 'var(--chart-4)'],
      ['label' => 'Not started', 'value' => 6, 'color' => 'var(--chart-5)'],
  ];

  $bigData = [
      ['label' => '2021', 'values' => ['users' => 1200000]],
      ['label' => '2022', 'values' => ['users' => 3400000]],
      ['label' => '2023', 'values' => ['users' => 5200000]],
      ['label' => '2024', 'values' => ['users' => 8900000]],
  ];
  $bigConfig = [
      'users' => ['label' => 'Users', 'color' => 'var(--chart-2)'],
  ];

  $negativeData = [
      ['label' => 'Jan', 'values' => ['balance' => 120]],
      ['label' => 'Feb', 'values' => ['balance' => -45]],
      ['label' => 'Mar', 'values' => ['balance' => 80]],
      ['label' => 'Apr', 'values' => ['balance' => -110]],
      ['label' => 'May', 'values' => ['balance' => 60]],
  ];
  $negativeConfig = [
      'balance' => ['label' => 'Balance', 'color' => 'var(--chart-3)'],
  ];
@endphp

<div class="space-y-10 overflow-hidden">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h21'] !!}</h2>
    <x-playground.example
  id="grouped-vertical-bars"
  :title="$c['examples']['grouped-vertical-bars']['title']"
  :description="$c['examples']['grouped-vertical-bars']['description'] ?? null"
  :note="$c['examples']['grouped-vertical-bars']['note'] ?? null"
>
      <x-slot:preview>
        <x-ui::chart :data="$barData" :config="$barConfig" tooltip="follow" />
      </x-slot:preview>
      <x-slot:code>
@verbatim
<x-ui::chart :data="$barData" :config="$barConfig" tooltip="follow" />
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h22'] !!}</h2>
    <x-playground.example
  id="long-category-names"
  :title="$c['examples']['long-category-names']['title']"
  :description="$c['examples']['long-category-names']['description'] ?? null"
  :note="$c['examples']['long-category-names']['note'] ?? null"
>
      <x-slot:preview>
        <x-ui::chart type="horizontal-bar" :data="$hbarData" :config="$hbarConfig" tooltip="follow" />
      </x-slot:preview>
      <x-slot:code>
@verbatim
<x-ui::chart type="horizontal-bar" :data="$hbarData" :config="$hbarConfig" tooltip="follow" />
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h23'] !!}</h2>
    <x-playground.example
  id="three-series-with-markers"
  :title="$c['examples']['three-series-with-markers']['title']"
  :description="$c['examples']['three-series-with-markers']['description'] ?? null"
  :note="$c['examples']['three-series-with-markers']['note'] ?? null"
>
      <x-slot:preview>
        <x-ui::chart type="line" :data="$lineData" :config="$lineConfig" tooltip="follow" />
      </x-slot:preview>
      <x-slot:code>
@verbatim
<x-ui::chart type="line" :data="$lineData" :config="$lineConfig" tooltip="follow" />
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h24'] !!}</h2>
    <x-playground.example
  id="single-and-multiple-series"
  :title="$c['examples']['single-and-multiple-series']['title']"
  :description="$c['examples']['single-and-multiple-series']['description'] ?? null"
  :note="$c['examples']['single-and-multiple-series']['note'] ?? null"
>
      <x-slot:preview>
        <x-ui::chart type="area" :data="$areaData" :config="$areaConfig" tooltip="follow" />
      </x-slot:preview>
      <x-slot:code>
@verbatim
<x-ui::chart type="area" :data="$areaData" :config="$areaConfig" tooltip="follow" />
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h25'] !!}</h2>
    <x-playground.example
  id="share-of-traffic"
  :title="$c['examples']['share-of-traffic']['title']"
  :description="$c['examples']['share-of-traffic']['description'] ?? null"
  :note="$c['examples']['share-of-traffic']['note'] ?? null"
>
      <x-slot:preview>
        <x-ui::chart type="pie" :data="$pieData" tooltip="follow" />
      </x-slot:preview>
      <x-slot:code>
@verbatim
<x-ui::chart type="pie" :data="$pieData" tooltip="follow" />
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h26'] !!}</h2>
    <x-playground.example
  id="task-status-with-total"
  :title="$c['examples']['task-status-with-total']['title']"
  :description="$c['examples']['task-status-with-total']['description'] ?? null"
  :note="$c['examples']['task-status-with-total']['note'] ?? null"
>
      <x-slot:preview>
        <x-ui::chart type="donut" :data="$donutData" tooltip="follow" center-label="100 tasks" />
      </x-slot:preview>
      <x-slot:code>
@verbatim
<x-ui::chart type="donut" :data="$donutData" tooltip="follow" center-label="100 tasks" />
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h27'] !!}</h2>
    <div class="grid gap-4 lg:grid-cols-2">
      <x-playground.example
  id="follow-cursor"
  :title="$c['examples']['follow-cursor']['title']"
  :description="$c['examples']['follow-cursor']['description'] ?? null"
  :note="$c['examples']['follow-cursor']['note'] ?? null"
>
        <x-slot:preview>
          <x-ui::chart :data="$barData" :config="$barConfig" tooltip="follow" :show-legend="false" />
        </x-slot:preview>
        <x-slot:code>
@verbatim
<x-ui::chart :data="$barData" :config="$barConfig" tooltip="follow" />
@endverbatim
        </x-slot:code>
      </x-playground.example>
      <x-playground.example
  id="fixed-position"
  :title="$c['examples']['fixed-position']['title']"
  :description="$c['examples']['fixed-position']['description'] ?? null"
  :note="$c['examples']['fixed-position']['note'] ?? null"
>
        <x-slot:preview>
          <x-ui::chart :data="$barData" :config="$barConfig" tooltip="fixed" :show-legend="false" />
        </x-slot:preview>
        <x-slot:code>
@verbatim
<x-ui::chart :data="$barData" :config="$barConfig" tooltip="fixed" />
@endverbatim
        </x-slot:code>
      </x-playground.example>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h28'] !!}</h2>
    <x-playground.example
  id="custom-series-and-segment-colours"
  :title="$c['examples']['custom-series-and-segment-colours']['title']"
  :description="$c['examples']['custom-series-and-segment-colours']['description'] ?? null"
  :note="$c['examples']['custom-series-and-segment-colours']['note'] ?? null"
>
      <x-slot:preview>
        <div class="grid gap-4 lg:grid-cols-2">
          <x-ui::chart :data="$barData" :config="[
            'desktop' => ['label' => 'Desktop', 'color' => 'oklch(0.62 0.19 255)'],
            'mobile' => ['label' => 'Mobile', 'color' => 'oklch(0.72 0.16 145)'],
          ]" tooltip="follow" />
          <x-ui::chart type="pie" :data="[
            ['label' => 'A', 'value' => 30, 'color' => 'oklch(0.62 0.19 255)'],
            ['label' => 'B', 'value' => 25, 'color' => 'oklch(0.72 0.16 145)'],
            ['label' => 'C', 'value' => 25, 'color' => 'oklch(0.75 0.15 60)'],
            ['label' => 'D', 'value' => 20, 'color' => 'oklch(0.62 0.2 25)'],
          ]" tooltip="follow" />
        </div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
<x-ui::chart :data="$barData" :config="[
  'desktop' => ['label' => 'Desktop', 'color' => 'oklch(0.62 0.19 255)'],
  'mobile' => ['label' => 'Mobile', 'color' => 'oklch(0.72 0.16 145)'],
]" tooltip="follow" />
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h29'] !!}</h2>
    <x-playground.example
  id="large-values"
  :title="$c['examples']['large-values']['title']"
  :description="$c['examples']['large-values']['description'] ?? null"
  :note="$c['examples']['large-values']['note'] ?? null"
>
      <x-slot:preview>
        <x-ui::chart type="bar" :data="$bigData" :config="$bigConfig" tooltip="follow" format="compact" />
      </x-slot:preview>
      <x-slot:code>
@verbatim
<x-ui::chart type="bar" :data="$bigData" :config="$bigConfig" tooltip="follow" format="compact" />
@endverbatim
      </x-slot:code>
    </x-playground.example>

    <x-playground.example
  id="negative-values"
  :title="$c['examples']['negative-values']['title']"
  :description="$c['examples']['negative-values']['description'] ?? null"
  :note="$c['examples']['negative-values']['note'] ?? null"
>
      <x-slot:preview>
        <x-ui::chart type="bar" :data="$negativeData" :config="$negativeConfig" tooltip="follow" />
      </x-slot:preview>
      <x-slot:code>
@verbatim
<x-ui::chart type="bar" :data="$negativeData" :config="$negativeConfig" tooltip="follow" />
@endverbatim
      </x-slot:code>
    </x-playground.example>

    <x-playground.example
  id="hidden-axes"
  :title="$c['examples']['hidden-axes']['title']"
  :description="$c['examples']['hidden-axes']['description'] ?? null"
  :note="$c['examples']['hidden-axes']['note'] ?? null"
>
      <x-slot:preview>
        <x-ui::chart type="line" :data="$lineData" :config="$lineConfig" tooltip="follow" :show-grid="false" :show-x-axis="false" :show-y-axis="false" :show-legend="false" height="180" />
      </x-slot:preview>
      <x-slot:code>
@verbatim
<x-ui::chart type="line" :data="$lineData" :config="$lineConfig" tooltip="follow" show-grid="false" show-x-axis="false" show-y-axis="false" show-legend="false" :height="180" />
@endverbatim
      </x-slot:code>
    </x-playground.example>

    <x-playground.example
  id="empty-data"
  :title="$c['examples']['empty-data']['title']"
  :description="$c['examples']['empty-data']['description'] ?? null"
  :note="$c['examples']['empty-data']['note'] ?? null"
>
      <x-slot:preview>
        <x-ui::chart type="bar" :data="[]" :config="[]" tooltip="follow" />
      </x-slot:preview>
      <x-slot:code>
@verbatim
<x-ui::chart type="bar" :data="[]" :config="[]" tooltip="follow" />
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  @include('playground.partials.api', [
  'demo' => 'chart',
  'title' => 'x-ui::chart',
  'props' => [
    ['type', 'string', 'bar'],
    ['data', 'array', '[]'],
    ['config', 'array', '[]'],
    ['show-legend', 'bool', 'true'],
    ['show-tooltip', 'bool', 'true'],
    ['tooltip', 'string', 'follow'],
    ['show-grid', 'bool', 'true'],
    ['show-x-axis', 'bool', 'true'],
    ['show-y-axis', 'bool', 'true'],
    ['height', 'int|null', '360'],
    ['format', 'string', 'number'],
    ['fill-opacity', 'float|null', '0.18'],
    ['donut-thickness', 'float|null', '0.38'],
    ['center-label', 'string|null', 'null'],
    ['show-center', 'bool', 'true'],
    ['title', 'string|null', 'null'],
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
  ],
  'slots' => [
  ],
])
</div>