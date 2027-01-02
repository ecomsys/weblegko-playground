<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class HoverCardTrigger extends Component
{
    protected static ?string $view = 'ui::HoverCard.hover-card-trigger';
    public function __construct(public ?string $href = null, public ?string $as = null) {}

    public function tag(): string
    {
        return ($this->as === 'a' || $this->href !== null) ? 'a' : 'button';
    }
}
