<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class TabsTrigger extends Component
{
    protected static ?string $view = 'ui::Tabs.tabs-trigger';
    public function __construct(public string $value, public bool $disabled = false) {}
}
