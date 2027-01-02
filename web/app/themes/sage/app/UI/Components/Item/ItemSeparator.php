<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class ItemSeparator extends Component
{
    protected static ?string $view = 'ui::Item.item-separator';
    public function __construct(public string $orientation = 'horizontal') {}
}
