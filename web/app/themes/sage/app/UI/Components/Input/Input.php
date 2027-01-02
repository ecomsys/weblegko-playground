<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Input extends Component
{
    protected static ?string $view = 'ui::Input.input';
    public function __construct(public string $type = 'text') {}
}
