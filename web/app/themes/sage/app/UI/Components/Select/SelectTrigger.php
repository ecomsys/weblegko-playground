<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class SelectTrigger extends Component
{
    protected static ?string $view = 'ui::Select.select-trigger';
    public function __construct(public string $size = 'default') {}
}
