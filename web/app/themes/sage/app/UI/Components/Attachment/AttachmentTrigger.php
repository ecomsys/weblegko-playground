<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class AttachmentTrigger extends Component
{
    protected static ?string $view = 'ui::Attachment.attachment-trigger';
    public function __construct(public ?string $href = null, public ?string $as = null) {}

    public function tag(): string
    {
        return ($this->as === 'a' || $this->href !== null) ? 'a' : 'button';
    }
}
