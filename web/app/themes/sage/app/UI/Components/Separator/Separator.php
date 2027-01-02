<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Separator extends Component
{
    protected static ?string $view = 'ui::Separator.separator';
    public function __construct(public string $orientation = 'horizontal') {}
}
