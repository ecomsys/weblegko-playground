<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class DrawerContent extends Component
{
    protected static ?string $view = 'ui::Drawer.drawer-content';
    public function __construct(public string $direction = 'bottom', public bool $handle = true) {}
}
