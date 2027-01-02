<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class ButtonGroupSeparator extends Component
{
    protected static ?string $view = 'ui::ButtonGroup.button-group-separator';
    public function __construct(public string $orientation = 'vertical') {}
}
