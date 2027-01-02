<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class FieldError extends Component
{
    protected static ?string $view = 'ui::Field.field-error';
    public function __construct(public array $errors = []) {}
}
