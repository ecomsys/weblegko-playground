<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class RadioGroupItem extends Component
{
    protected static ?string $view = 'ui::RadioGroup.radio-group-item';
    public function __construct(
        public string $value,
        public ?string $id = null,
        public bool $disabled = false,
    ) {}
}
