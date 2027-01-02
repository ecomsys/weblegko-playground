<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class ToggleGroup extends Component
{
    protected static ?string $view = 'ui::ToggleGroup.toggle-group';
    public function __construct(
        public string $type = 'single',
        public string|array|null $value = null,
        public string $orientation = 'horizontal',
        public string $variant = 'default',
        public string $size = 'default',
        public string|int $spacing = 2,
    ) {}
}
