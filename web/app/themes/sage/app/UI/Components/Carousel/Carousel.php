<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Carousel extends Component
{
    protected static ?string $view = 'ui::Carousel.carousel';
    public function __construct(
        public string $orientation = 'horizontal',
        public int $gap = 4,
    ) {}
}
