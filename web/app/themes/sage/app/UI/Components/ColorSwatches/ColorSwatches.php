<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

/**
 * Color swatch selector with selected/disabled states, labels and keyboard support.
 */
class ColorSwatches extends Component
{
    protected static ?string $view = 'ui::ColorSwatches.color-swatches';
    public function __construct(
        public ?string $name = null,
        public ?string $value = null,
        public array $options = [],
        public string $shape = 'circle',
        public string $size = 'default',
        public bool $disabled = false,
        public bool $readonly = false,
        public bool $invalid = false,
        public bool $required = false,
        public bool $showLabels = false,
        public string $label = 'Color',
    ) {}
}
