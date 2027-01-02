<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Tabs extends Component
{
    protected static ?string $view = 'ui::Tabs.tabs';
    public function __construct(public ?string $value = null, public string $orientation = 'horizontal') {}
}
