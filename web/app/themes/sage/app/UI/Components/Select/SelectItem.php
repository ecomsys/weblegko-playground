<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class SelectItem extends Component
{
    protected static ?string $view = 'ui::Select.select-item';
    public function __construct(public string $value, public bool $disabled = false) {}
}
