<?php

namespace App\Modules\WebSite\UseCases\Presentation\Table;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\WebSite\UseCases\Presentation\Table\Handlers\BuildTable;

final class TableOfPresentationsService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
