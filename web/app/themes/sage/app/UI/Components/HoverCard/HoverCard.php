<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class HoverCard extends Component
{
    protected static ?string $view = 'ui::HoverCard.hover-card';
    public function __construct(
        public bool $open = false,
        public int $openDelay = 700,
        public int $closeDelay = 300,
    ) {}
}
