<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class ScrollArea extends Component
{
    protected static ?string $view = 'ui::ScrollArea.scroll-area';
    public function __construct(
        public string $scrollbarVisibility = 'always',
        public ?string $scrollbarSize = null,
        public ?string $scrollbarIdleSize = null,
    ) {}
}
