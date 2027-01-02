<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class RadioGroup extends Component
{
    protected static ?string $view = 'ui::RadioGroup.radio-group';
    public function __construct(
        public ?string $name = null,
        public ?string $value = null,
        public string $orientation = 'vertical',
    ) {}
}
