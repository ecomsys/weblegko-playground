<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class CodeBlockCopyButton extends Component
{
    protected static ?string $view = 'ui::CodeBlock.code-block-copy-button';
    public function __construct(public string $value = '') {}
}
