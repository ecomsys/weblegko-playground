<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Checkbox extends Component
{
    protected static ?string $view = 'ui::Checkbox.checkbox';
    public function __construct(
        public ?string $id = null,
        public ?string $name = null,
        public string $value = 'on',
        public bool $checked = false,
        public bool $disabled = false,
        public bool $indeterminate = false,
    ) {}
}
