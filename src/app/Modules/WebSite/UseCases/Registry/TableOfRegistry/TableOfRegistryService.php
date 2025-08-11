<?php

namespace App\Modules\WebSite\UseCases\Registry\TableOfRegistry;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Handlers\BuildTable;

final class TableOfRegistryService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
