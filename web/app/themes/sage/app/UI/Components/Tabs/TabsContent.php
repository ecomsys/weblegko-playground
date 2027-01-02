<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class TabsContent extends Component
{
    protected static ?string $view = 'ui::Tabs.tabs-content';
    public function __construct(public string $value) {}
}
