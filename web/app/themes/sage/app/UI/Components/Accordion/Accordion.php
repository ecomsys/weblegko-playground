<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Accordion extends Component
{
    protected static ?string $view = 'ui::Accordion.accordion';
    public function __construct(
        public string $type = 'single',
        public bool $collapsible = true,
        public string|array|null $value = null,
    ) {}
}
