<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class NavigationMenuLink extends Component
{
    protected static ?string $view = 'ui::NavigationMenu.navigation-menu-link';
    public function __construct(public ?string $href = null, public bool $active = false) {}
}
