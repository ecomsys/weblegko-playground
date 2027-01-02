<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class MenubarCheckboxItem extends Component
{
    protected static ?string $view = 'ui::Menubar.menubar-checkbox-item';
    public function __construct(
        public bool $checked = false,
        public bool $disabled = false,
        public bool $inset = false,
        public ?string $value = null,
    ) {}
}
