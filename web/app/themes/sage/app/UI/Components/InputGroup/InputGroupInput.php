<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class InputGroupInput extends Component
{
    protected static ?string $view = 'ui::InputGroup.input-group-input';
    public function __construct(public string $type = 'text') {}
}
