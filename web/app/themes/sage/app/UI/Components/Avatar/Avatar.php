<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Avatar extends Component
{
    protected static ?string $view = 'ui::Avatar.avatar';
    public function __construct(public string $size = 'default') {}
}
