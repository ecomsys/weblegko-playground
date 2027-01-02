<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class PopoverContent extends Component
{
    protected static ?string $view = 'ui::Popover.popover-content';
    public function __construct(public string $side = 'bottom', public string $align = 'start') {}
}
