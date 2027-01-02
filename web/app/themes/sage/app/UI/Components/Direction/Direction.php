<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Direction extends Component
{
    protected static ?string $view = 'ui::Direction.direction';
    public function __construct(public string $dir = 'ltr') {}
}
