<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Dialog extends Component
{
    protected static ?string $view = 'ui::Dialog.dialog';
    public function __construct(public bool $open = false, public bool $closeOnBackdrop = true) {}
}
