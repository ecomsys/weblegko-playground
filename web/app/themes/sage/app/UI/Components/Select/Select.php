<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Select extends Component
{
    protected static ?string $view = 'ui::Select.select';
    public function __construct(
        public ?string $name = null,
        public ?string $value = null,
        public ?string $label = null,
        public string $placeholder = 'Select...',
        public bool $disabled = false,
    ) {}
}
