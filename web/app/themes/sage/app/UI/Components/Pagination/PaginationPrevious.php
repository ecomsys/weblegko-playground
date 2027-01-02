<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class PaginationPrevious extends Component
{
    protected static ?string $view = 'ui::Pagination.pagination-previous';
    public function __construct(public ?string $href = null, public string $text = 'Previous') {}
}
