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
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Chart renders an interactive SVG chart from a data array and a config map. It supports bar, horizontal bar, line, area, pie and donut charts, multiple series, colours, axes, scales, legends and cursor-following or fixed tooltips. Rendering happens in the browser from data passed by Blade, so several charts can live on one page without conflicts.
  </p>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">A. Vertical bar chart</h2>
    <x-playground.example
      title="Grouped vertical bars"
      description="Pass rows with label and values, plus config keyed by series name. The component calculates grouped bar widths, the y scale and grid automatically."
      note="Use tooltip=&quot;follow&quot; to make the tooltip follow the cursor. Use tooltip=&quot;fixed&quot; for a fixed corner tooltip.">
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
    <h2 class="text-lg font-semibold tracking-tight">B. Horizontal bar chart</h2>
    <x-playground.example
      title="Long category names"
      description="Horizontal bars place category labels on the left and the value scale on the bottom. Long labels are truncated instead of breaking the layout."
      note="Horizontal bars are useful for rankings and survey results.">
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
    <h2 class="text-lg font-semibold tracking-tight">C. Line chart</h2>
    <x-playground.example
      title="Three series with markers"
      description="Line charts render one polyline and markers per series. Hovering a category shows all series values in the tooltip."
      note="Use show-grid and show-axes to simplify the chart.">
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
    <h2 class="text-lg font-semibold tracking-tight">D. Area chart</h2>
    <x-playground.example
      title="Single and multiple series"
      description="Area charts fill the space under each line. Multiple areas use separate colours and low opacity to avoid visual merging."
      note="Set fill-opacity on a series or globally with fill-opacity.">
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
    <h2 class="text-lg font-semibold tracking-tight">E. Pie chart</h2>
    <x-playground.example
      title="Share of traffic"
      description="Pie data can use value on each row. The tooltip shows the absolute value and percentage. A legend is rendered below the chart."
      note="Rows may also use values with config, like cartesian charts.">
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
    <h2 class="text-lg font-semibold tracking-tight">F. Donut chart</h2>
    <x-playground.example
      title="Task status with total"
      description="Donut charts render a ring and show the total in the centre. Use center-label to replace the total text."
      note="Use donut-thickness to change the ring width.">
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
    <h2 class="text-lg font-semibold tracking-tight">G. Tooltip modes</h2>
    <div class="grid gap-4 lg:grid-cols-2">
      <x-playground.example
        title="Follow cursor"
        description="The tooltip moves with the cursor and stays inside the chart.">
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
        title="Fixed position"
        description="The tooltip stays in the top-right corner and updates as the cursor moves.">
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
    <h2 class="text-lg font-semibold tracking-tight">H. Colour customization</h2>
    <x-playground.example
      title="Custom series and segment colours"
      description="Colours can be set per series in config and per segment on pie or donut rows. CSS colour values and chart tokens both work."
      note="The library does not duplicate palettes between PHP, Blade and JavaScript; it forwards the configured values.">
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
    <h2 class="text-lg font-semibold tracking-tight">I. Axes and scales</h2>
    <x-playground.example
      title="Large values"
      description="Large values are formatted with grouped digits. The scale uses readable intervals."
      note="Set format=&quot;compact&quot; for 1.2M style labels.">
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
      title="Negative values"
      description="Bar and line charts support negative values. The zero line is shown inside the plot."
      note="Pie and donut clamp negative segments to zero because they are not meaningful there.">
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
      title="Hidden axes"
      description="Axes and grid can be hidden independently for compact sparkline-like charts."
      note="Use show-grid=&quot;false&quot;, show-x-axis=&quot;false&quot; and show-y-axis=&quot;false&quot;.">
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
      title="Empty data"
      description="Empty data renders an empty plot without JavaScript errors.">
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
    'title' => 'x-ui::chart',
    'description' => 'interactive SVG chart. Data and config are passed from Blade and rendered by Alpine.',
    'props' => [
      ['type', 'string', 'bar', 'bar, horizontal-bar, line, area, pie or donut.'],
      ['data', 'array', '[]', 'Rows. Cartesian rows use label and values. Circular rows use label and value, or label and values.'],
      ['config', 'array', '[]', 'Associative array keyed by series name with label, color and fillOpacity. Missing colours use --chart-1 to --chart-5.'],
      ['show-legend', 'bool', 'true', 'Shows the legend below the chart.'],
      ['show-tooltip', 'bool', 'true', 'Enables or disables tooltip.'],
      ['tooltip', 'string', 'follow', 'follow, fixed or none.'],
      ['show-grid', 'bool', 'true', 'Shows grid lines.'],
      ['show-x-axis', 'bool', 'true', 'Shows the x axis and labels.'],
      ['show-y-axis', 'bool', 'true', 'Shows the y axis and labels.'],
      ['height', 'int|null', '360', 'SVG height in viewBox units.'],
      ['format', 'string', 'number', 'number, compact or percent.'],
      ['fill-opacity', 'float|null', '0.18', 'Default area fill opacity.'],
      ['donut-thickness', 'float|null', '0.38', 'Donut ring thickness ratio.'],
      ['center-label', 'string|null', 'null', 'Text shown in the centre of a donut.'],
      ['show-center', 'bool', 'true', 'Shows the centre total for donuts.'],
      ['title', 'string|null', 'null', 'Accessible title and chart heading.'],
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [],
    'notes' => '<p>Data is rendered in the browser, so several charts can share one page. Each instance keeps its own tooltip and hover state. The hidden table provides a text fallback for assistive technology.</p>
      <p class="mt-2">Cartesian charts support negative values and automatic scales. Pie and donut charts clamp negative segments to zero. Empty data renders an empty plot.</p>
      <p class="mt-2">Touch devices use tap to select a point or segment and show the tooltip. Keyboard arrows move between categories or segments, and Escape hides the tooltip.</p>',
  ])
</div>