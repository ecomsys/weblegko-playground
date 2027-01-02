<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class AlertDialogContent extends Component
{
    protected static ?string $view = 'ui::AlertDialog.alert-dialog-content';
    public function __construct(public string $size = 'default') {}
}
