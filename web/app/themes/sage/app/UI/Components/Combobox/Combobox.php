<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Combobox extends Component
{
    protected static ?string $view = 'ui::Combobox.combobox';
    public function __construct(
        public ?string $name = null,
        public ?string $value = null,
        public string $placeholder = 'Select...',
        public bool $disabled = false,
    ) {}
}
