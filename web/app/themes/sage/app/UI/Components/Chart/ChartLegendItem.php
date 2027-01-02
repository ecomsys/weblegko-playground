<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class ChartLegendItem extends Component
{
    protected static ?string $view = 'ui::Chart.chart-legend-item';
    public function __construct(public string $label = '', public string $color = 'var(--chart-1)') {}
}
