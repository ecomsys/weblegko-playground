<?php

namespace App\UI\Components;

class AttachmentAction extends Button
{
    protected static ?string $view = 'ui::Attachment.attachment-action';
    public function __construct(
        public string $variant = 'ghost',
        public string $size = 'icon-xs',
        public string $type = 'button',
        public ?string $href = null,
        public ?string $as = null,
    ) {}
}
