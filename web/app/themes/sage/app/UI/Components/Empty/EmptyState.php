<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class EmptyState extends Component
{
    public function render()
    {
        return view('ui::Empty.empty');
    }
}
