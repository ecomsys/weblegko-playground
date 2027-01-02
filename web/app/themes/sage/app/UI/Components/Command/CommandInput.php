<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class CommandInput extends Component
{
    protected static ?string $view = 'ui::Command.command-input';
    public function __construct(
        public string $placeholder = 'Type a command or search...',
        public bool $disabled = false,
    ) {}
}
