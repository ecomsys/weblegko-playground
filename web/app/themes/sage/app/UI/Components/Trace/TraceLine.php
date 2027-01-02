<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class TraceLine extends Component
{
    protected static ?string $view = 'ui::Trace.trace-line';
    public function __construct(public ?string $status = null) {}
}
