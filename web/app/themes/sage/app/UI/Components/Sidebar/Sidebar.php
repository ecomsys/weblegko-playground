<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Sidebar extends Component
{
    protected static ?string $view = 'ui::Sidebar.sidebar';
    public function __construct(
        public string $side = 'left',
        public string $variant = 'sidebar',
        public string $collapsible = 'offcanvas',
    ) {}
}
