<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class PopoverTrigger extends Component
{
    protected static ?string $view = 'ui::Popover.popover-trigger';
    public function __construct(public bool $disabled = false) {}
}
