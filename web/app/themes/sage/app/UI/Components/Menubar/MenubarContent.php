<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class MenubarContent extends Component
{
    protected static ?string $view = 'ui::Menubar.menubar-content';
    public function __construct(public string $align = 'start') {}
}
