<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class CollapsibleTrigger extends Component
{
    protected static ?string $view = 'ui::Collapsible.collapsible-trigger';
    public function __construct(public bool $disabled = false) {}
}
