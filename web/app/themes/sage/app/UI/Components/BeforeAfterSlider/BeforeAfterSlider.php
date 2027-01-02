<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

/**
 * Interactive before/after image comparison slider.
 */
class BeforeAfterSlider extends Component
{
    protected static ?string $view = 'ui::BeforeAfterSlider.before-after-slider';
    public function __construct(
        public string $before = '',
        public string $after = '',
        public string $beforeAlt = 'Before',
        public string $afterAlt = 'After',
        public ?string $beforeLabel = null,
        public ?string $afterLabel = null,
        public int|float $position = 50,
        public string $orientation = 'horizontal',
        public bool $disabled = false,
        public string $label = 'Before and after comparison',
    ) {}

    public function initialPosition(): int
    {
        return (int) max(0, min(100, round((float) $this->position)));
    }
}
