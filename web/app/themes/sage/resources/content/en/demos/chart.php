<?php

return [
    'prose' => [
        'p1' => 'Chart renders an interactive SVG chart from a data array and a config map. It supports bar, horizontal bar, line, area, pie and donut charts, multiple series, colours, axes, scales, legends and cursor-following or fixed tooltips. Rendering happens in the browser from data passed by Blade, so several charts can live on one page without conflicts.',
        'h21' => 'A. Vertical bar chart',
        'h22' => 'B. Horizontal bar chart',
        'h23' => 'C. Line chart',
        'h24' => 'D. Area chart',
        'h25' => 'E. Pie chart',
        'h26' => 'F. Donut chart',
        'h27' => 'G. Tooltip modes',
        'h28' => 'H. Colour customization',
        'h29' => 'I. Axes and scales',
    ],
    'examples' => [
        'grouped-vertical-bars' => [
            'title' => 'Grouped vertical bars',
            'description' => 'Pass rows with label and values, plus config keyed by series name. The component calculates grouped bar widths, the y scale and grid automatically.',
            'note' => 'Use tooltip=&quot;follow&quot; to make the tooltip follow the cursor. Use tooltip=&quot;fixed&quot; for a fixed corner tooltip.',
        ],
        'long-category-names' => [
            'title' => 'Long category names',
            'description' => 'Horizontal bars place category labels on the left and the value scale on the bottom. Long labels are truncated instead of breaking the layout.',
            'note' => 'Horizontal bars are useful for rankings and survey results.',
        ],
        'three-series-with-markers' => [
            'title' => 'Three series with markers',
            'description' => 'Line charts render one polyline and markers per series. Hovering a category shows all series values in the tooltip.',
            'note' => 'Use show-grid and show-axes to simplify the chart.',
        ],
        'single-and-multiple-series' => [
            'title' => 'Single and multiple series',
            'description' => 'Area charts fill the space under each line. Multiple areas use separate colours and low opacity to avoid visual merging.',
            'note' => 'Set fill-opacity on a series or globally with fill-opacity.',
        ],
        'share-of-traffic' => [
            'title' => 'Share of traffic',
            'description' => 'Pie data can use value on each row. The tooltip shows the absolute value and percentage. A legend is rendered below the chart.',
            'note' => 'Rows may also use values with config, like cartesian charts.',
        ],
        'task-status-with-total' => [
            'title' => 'Task status with total',
            'description' => 'Donut charts render a ring and show the total in the centre. Use center-label to replace the total text.',
            'note' => 'Use donut-thickness to change the ring width.',
        ],
        'follow-cursor' => [
            'title' => 'Follow cursor',
            'description' => 'The tooltip moves with the cursor and stays inside the chart.',
        ],
        'fixed-position' => [
            'title' => 'Fixed position',
            'description' => 'The tooltip stays in the top-right corner and updates as the cursor moves.',
        ],
        'custom-series-and-segment-colours' => [
            'title' => 'Custom series and segment colours',
            'description' => 'Colours can be set per series in config and per segment on pie or donut rows. CSS colour values and chart tokens both work.',
            'note' => 'The library does not duplicate palettes between PHP, Blade and JavaScript; it forwards the configured values.',
        ],
        'large-values' => [
            'title' => 'Large values',
            'description' => 'Large values are formatted with grouped digits. The scale uses readable intervals.',
            'note' => 'Set format=&quot;compact&quot; for 1.2M style labels.',
        ],
        'negative-values' => [
            'title' => 'Negative values',
            'description' => 'Bar and line charts support negative values. The zero line is shown inside the plot.',
            'note' => 'Pie and donut clamp negative segments to zero because they are not meaningful there.',
        ],
        'hidden-axes' => [
            'title' => 'Hidden axes',
            'description' => 'Axes and grid can be hidden independently for compact sparkline-like charts.',
            'note' => 'Use show-grid=&quot;false&quot;, show-x-axis=&quot;false&quot; and show-y-axis=&quot;false&quot;.',
        ],
        'empty-data' => [
            'title' => 'Empty data',
            'description' => 'Empty data renders an empty plot without JavaScript errors.',
        ],
    ],
    'api' => [
        'x-ui::chart' => [
            'description' => 'interactive SVG chart. Data and config are passed from Blade and rendered by Alpine.',
            'props' => [
                'type' => 'bar, horizontal-bar, line, area, pie or donut.',
                'data' => 'Rows. Cartesian rows use label and values. Circular rows use label and value, or label and values.',
                'config' => 'Associative array keyed by series name with label, color and fillOpacity. Missing colours use --chart-1 to --chart-5.',
                'show-legend' => 'Shows the legend below the chart.',
                'show-tooltip' => 'Enables or disables tooltip.',
                'tooltip' => 'follow, fixed or none.',
                'show-grid' => 'Shows grid lines.',
                'show-x-axis' => 'Shows the x axis and labels.',
                'show-y-axis' => 'Shows the y axis and labels.',
                'height' => 'SVG height in viewBox units.',
                'format' => 'number, compact or percent.',
                'fill-opacity' => 'Default area fill opacity.',
                'donut-thickness' => 'Donut ring thickness ratio.',
                'center-label' => 'Text shown in the centre of a donut.',
                'show-center' => 'Shows the centre total for donuts.',
                'title' => 'Accessible title and chart heading.',
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'notes' => '<p>Data is rendered in the browser, so several charts can share one page. Each instance keeps its own tooltip and hover state. The hidden table provides a text fallback for assistive technology.</p>
      <p class="mt-2">Cartesian charts support negative values and automatic scales. Pie and donut charts clamp negative segments to zero. Empty data renders an empty plot.</p>
      <p class="mt-2">Touch devices use tap to select a point or segment and show the tooltip. Keyboard arrows move between categories or segments, and Escape hides the tooltip.</p>',
        ],
    ],
];
