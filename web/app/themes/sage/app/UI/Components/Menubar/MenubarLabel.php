<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class MenubarLabel extends Component
{
    protected static ?string $view = 'ui::Menubar.menubar-label';
    public function __construct(public bool $inset = false) {}
}
