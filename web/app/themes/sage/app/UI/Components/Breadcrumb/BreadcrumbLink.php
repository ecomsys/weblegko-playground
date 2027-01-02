<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class BreadcrumbLink extends Component
{
    protected static ?string $view = 'ui::Breadcrumb.breadcrumb-link';
    public function __construct(public ?string $href = null) {}
}
