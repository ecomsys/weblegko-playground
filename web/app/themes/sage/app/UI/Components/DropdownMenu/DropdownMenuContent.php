<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class DropdownMenuContent extends Component
{
    protected static ?string $view = 'ui::DropdownMenu.dropdown-menu-content';
    public function __construct(public string $align = 'start', public string $side = 'bottom') {}
}
