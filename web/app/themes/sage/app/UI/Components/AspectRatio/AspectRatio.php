<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class AspectRatio extends Component
{
    protected static ?string $view = 'ui::AspectRatio.aspect-ratio';
    public function __construct(public string $ratio = '16/9') {}
}
