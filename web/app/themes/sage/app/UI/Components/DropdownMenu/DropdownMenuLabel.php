<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class DropdownMenuLabel extends Component
{
    protected static ?string $view = 'ui::DropdownMenu.dropdown-menu-label';
    public function __construct(public bool $inset = false) {}
}
