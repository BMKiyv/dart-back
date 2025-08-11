<?php

namespace App\Modules\AccessAdministrator\UseCases\Dart\TableOfDarts;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\AccessAdministrator\UseCases\Dart\TableOfDarts\Handlers\BuildTable;

final class TableOfDartsService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
