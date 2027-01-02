<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class MenubarSubTrigger extends Component
{
    protected static ?string $view = 'ui::Menubar.menubar-sub-trigger';
    public function __construct(public bool $inset = false, public bool $disabled = false) {}
}
