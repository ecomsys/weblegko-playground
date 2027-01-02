<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class SidebarProvider extends Component
{
    protected static ?string $view = 'ui::Sidebar.sidebar-provider';
    public function __construct(
        public ?bool $open = null,
        public string $shortcut = 'b',
        public bool $persist = true,
    ) {}
}
