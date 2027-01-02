<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class TraceCollapsible extends Component
{
    protected static ?string $view = 'ui::Trace.trace-collapsible';
    public function __construct(public bool $open = false) {}
}
