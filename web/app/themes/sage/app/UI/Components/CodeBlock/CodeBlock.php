<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class CodeBlock extends Component
{
    protected static ?string $view = 'ui::CodeBlock.code-block';
    public function __construct(public string $variant = 'default', public string $size = 'default') {}

    public function classes(): string
    {
        $base = 'group/code-block relative flex w-full min-w-0 flex-col overflow-hidden rounded-lg text-sm has-[>[data-slot=code-block-content]:focus-visible]:ring-3 has-[>[data-slot=code-block-content]:focus-visible]:ring-ring/50 data-[size=sm]:text-xs';

        $variants = [
            'default' => 'border border-input text-foreground has-[>[data-slot=code-block-content]:focus-visible]:border-ring dark:bg-input/30',
            'destructive' => 'border border-destructive/30 text-destructive dark:border-destructive/40',
        ];

        return $this->cx($base, $variants[$this->variant] ?? $variants['default']);
    }
}
