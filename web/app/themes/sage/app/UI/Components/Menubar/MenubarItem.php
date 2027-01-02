<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class MenubarItem extends Component
{
    protected static ?string $view = 'ui::Menubar.menubar-item';
    public function __construct(
        public string $variant = 'default',
        public bool $disabled = false,
        public bool $inset = false,
        public ?string $value = null,
    ) {}
}
