<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Spinner extends Component
{
    protected static ?string $view = 'ui::Spinner.spinner';
    public function __construct(public string $label = 'Loading') {}
}
