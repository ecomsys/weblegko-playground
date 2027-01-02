<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class AlertDialog extends Component
{
    protected static ?string $view = 'ui::AlertDialog.alert-dialog';
    public function __construct(public bool $open = false) {}
}
