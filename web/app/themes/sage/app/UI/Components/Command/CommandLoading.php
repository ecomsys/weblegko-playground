<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class CommandLoading extends Component
{
    protected static ?string $view = 'ui::Command.command-loading';
    public function __construct(public string $label = 'Loading...') {}
}
