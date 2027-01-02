<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class PaginationNext extends Component
{
    protected static ?string $view = 'ui::Pagination.pagination-next';
    public function __construct(public ?string $href = null, public string $text = 'Next') {}
}
