<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Card extends Component
{
    protected static ?string $view = 'ui::Card.card';
    public function __construct(public string $size = 'default') {}
}
