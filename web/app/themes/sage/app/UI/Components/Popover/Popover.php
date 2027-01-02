<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Popover extends Component
{
    protected static ?string $view = 'ui::Popover.popover';
    public function __construct(public bool $open = false) {}
}
