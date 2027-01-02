<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class TabsList extends Component
{
    protected static ?string $view = 'ui::Tabs.tabs-list';
    public function __construct(public string $variant = 'default') {}
}
