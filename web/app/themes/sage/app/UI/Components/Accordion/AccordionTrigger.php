<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class AccordionTrigger extends Component
{
    protected static ?string $view = 'ui::Accordion.accordion-trigger';
    public function __construct(public bool $disabled = false) {}
}
