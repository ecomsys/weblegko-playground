<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class AlertDialogCancel extends Component
{
    protected static ?string $view = 'ui::AlertDialog.alert-dialog-cancel';
    public function __construct(public bool $close = true) {}
}
