<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class CommandDialog extends Component
{
    protected static ?string $view = 'ui::Command.command-dialog';
    public function __construct(
        public bool $open = false,
        public string $title = 'Command Palette',
        public string $description = 'Search for a command to run...',
        public bool $showCloseButton = false,
    ) {}
}
