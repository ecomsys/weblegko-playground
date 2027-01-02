<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class ResizablePanel extends Component
{
    protected static ?string $view = 'ui::Resizable.resizable-panel';
    public function __construct(
        public string|int|float|null $defaultSize = null,
        public string|int|float|null $minSize = 10,
        public string|int|float|null $maxSize = 90,
    ) {}
}
