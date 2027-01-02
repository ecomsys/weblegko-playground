<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class SheetContent extends Component
{
    protected static ?string $view = 'ui::Sheet.sheet-content';
    public function __construct(public string $side = 'right', public bool $showClose = true) {}
}
