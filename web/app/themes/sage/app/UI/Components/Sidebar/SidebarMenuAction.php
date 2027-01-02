<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class SidebarMenuAction extends Component
{
    protected static ?string $view = 'ui::Sidebar.sidebar-menu-action';
    public function __construct(public bool $showOnHover = false) {}
}
