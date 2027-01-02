<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

/**
 * Interactive user rating input with hover preview and keyboard support.
 */
class RatingInput extends Component
{
    protected static ?string $view = 'ui::RatingInput.rating-input';
    public function __construct(
        public ?string $name = null,
        public float $value = 0,
        public int $max = 5,
        public string $size = 'default',
        public bool $disabled = false,
        public bool $readonly = false,
        public bool $invalid = false,
        public bool $required = false,
        public bool $allowClear = true,
        public ?string $id = null,
        public string $label = 'Rating',
        public ?string $ariaLabel = null,
    ) {}

    public function maxStars(): int
    {
        return max(1, min(10, $this->max));
    }
}
