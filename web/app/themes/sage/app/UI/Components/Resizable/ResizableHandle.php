<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class ResizableHandle extends Component
{
    protected static ?string $view = 'ui::Resizable.resizable-handle';
    public function __construct(public bool $withHandle = false) {}
}
