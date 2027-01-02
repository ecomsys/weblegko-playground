<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class DropdownMenuTrigger extends Component
{
    protected static ?string $view = 'ui::DropdownMenu.dropdown-menu-trigger';
    public function __construct(public bool $disabled = false) {}
}
