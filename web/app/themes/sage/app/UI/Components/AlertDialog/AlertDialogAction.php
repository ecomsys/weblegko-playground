<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class AlertDialogAction extends Component
{
    protected static ?string $view = 'ui::AlertDialog.alert-dialog-action';
    public function __construct(public bool $close = true) {}
}
