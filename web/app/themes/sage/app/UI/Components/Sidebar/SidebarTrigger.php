<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class SidebarTrigger extends Component
{
    protected static ?string $view = 'ui::Sidebar.sidebar-trigger';
    public function __construct(public bool $disabled = false) {}
}
