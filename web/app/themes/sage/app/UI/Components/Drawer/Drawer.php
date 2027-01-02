<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Drawer extends Component
{
    protected static ?string $view = 'ui::Drawer.drawer';
    public function __construct(public bool $open = false) {}
}
