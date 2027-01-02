<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Command extends Component
{
    protected static ?string $view = 'ui::Command.command';
    public function __construct(public ?string $label = null) {}
}
