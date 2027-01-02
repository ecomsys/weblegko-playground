<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class CommandItem extends Component
{
    protected static ?string $view = 'ui::Command.command-item';
    public function __construct(
        public ?string $value = null,
        public bool $disabled = false,
        public string|array|null $keywords = null,
    ) {}
}
