<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Sheet extends Component
{
    protected static ?string $view = 'ui::Sheet.sheet';
    public function __construct(public bool $open = false) {}
}
