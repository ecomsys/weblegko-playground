<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class AccordionItem extends Component
{
    protected static ?string $view = 'ui::Accordion.accordion-item';
    public function __construct(public string $value) {}
}
