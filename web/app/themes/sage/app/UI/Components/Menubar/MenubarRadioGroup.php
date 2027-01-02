<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class MenubarRadioGroup extends Component
{
    protected static ?string $view = 'ui::Menubar.menubar-radio-group';
    public function __construct(public ?string $value = null) {}
}
