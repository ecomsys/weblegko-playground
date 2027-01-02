<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class FieldLegend extends Component
{
    protected static ?string $view = 'ui::Field.field-legend';
    public function __construct(public string $variant = 'legend') {}
}
