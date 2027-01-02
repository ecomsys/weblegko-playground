<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class DialogContent extends Component
{
    protected static ?string $view = 'ui::Dialog.dialog-content';
    public function __construct(public bool $showClose = true) {}
}
