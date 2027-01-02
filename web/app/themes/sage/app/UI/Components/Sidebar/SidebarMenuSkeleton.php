<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class SidebarMenuSkeleton extends Component
{
    protected static ?string $view = 'ui::Sidebar.sidebar-menu-skeleton';
    public function __construct(public bool $showIcon = false) {}
}
