<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class MenubarRadioItem extends Component
{
    protected static ?string $view = 'ui::Menubar.menubar-radio-item';
    public function __construct(
        public string $value,
        public bool $disabled = false,
        public bool $inset = false,
    ) {}
}
