<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class MessageScrollerItem extends Component
{
    protected static ?string $view = 'ui::MessageScroller.message-scroller-item';
    public function __construct(public ?string $messageId = null, public bool $scrollAnchor = false) {}
}
