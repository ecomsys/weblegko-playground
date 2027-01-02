<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Tooltip extends Component
{
    protected static ?string $view = 'ui::Tooltip.tooltip';
    public function __construct(public bool $open = false) {}
}
