<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Collapsible extends Component
{
    protected static ?string $view = 'ui::Collapsible.collapsible';
    public function __construct(public bool $open = false) {}
}
