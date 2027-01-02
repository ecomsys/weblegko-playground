<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class SidebarSeparator extends Component
{
    protected static ?string $view = 'ui::Sidebar.sidebar-separator';
    public function __construct(public string $orientation = 'horizontal') {}
}
