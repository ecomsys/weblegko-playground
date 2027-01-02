<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class ResizablePanelGroup extends Component
{
    protected static ?string $view = 'ui::Resizable.resizable-panel-group';
    public function __construct(public string $orientation = 'horizontal') {}
}
