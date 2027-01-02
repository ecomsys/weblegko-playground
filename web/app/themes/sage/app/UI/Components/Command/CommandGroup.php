<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class CommandGroup extends Component
{
    protected static ?string $view = 'ui::Command.command-group';
    public function __construct(public ?string $heading = null) {}
}
