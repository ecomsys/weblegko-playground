<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class ComboboxInput extends Component
{
    protected static ?string $view = 'ui::Combobox.combobox-input';
    public function __construct(
        public bool $showTrigger = true,
        public bool $showClear = false,
        public ?string $id = null,
    ) {}
}
