<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class ComboboxItem extends Component
{
    protected static ?string $view = 'ui::Combobox.combobox-item';
    public function __construct(
        public string $value,
        public bool $disabled = false,
    ) {}
}
