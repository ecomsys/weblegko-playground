<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class MessageScrollerProvider extends Component
{
    protected static ?string $view = 'ui::MessageScroller.message-scroller-provider';
    public function __construct(public bool $autoScroll = true, public string $defaultScrollPosition = 'end') {}
}
