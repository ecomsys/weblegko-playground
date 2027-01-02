<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Calendar extends Component
{
    protected static ?string $view = 'ui::Calendar.calendar';
    public function __construct(
        public ?string $value = null,
        public ?string $month = null,
        public ?string $min = null,
        public ?string $max = null,
        public ?string $name = null,
        public int $weekStartsOn = 0,
        public bool $showOutsideDays = true,
        public array $disabled = [],
        public string $mode = 'single',
        public ?string $start = null,
        public ?string $end = null,
        public ?string $locale = null,
    ) {}
}
