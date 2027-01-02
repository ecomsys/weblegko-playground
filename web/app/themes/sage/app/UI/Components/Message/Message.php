<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class Message extends Component
{
    protected static ?string $view = 'ui::Message.message';
    public function __construct(public string $align = 'start', public string $variant = 'default') {}
}
