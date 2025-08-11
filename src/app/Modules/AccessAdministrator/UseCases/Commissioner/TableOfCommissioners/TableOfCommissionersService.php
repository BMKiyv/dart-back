<?php

namespace App\Modules\AccessAdministrator\UseCases\Commissioner\TableOfCommissioners;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\AccessAdministrator\UseCases\Commissioner\TableOfCommissioners\Handlers\BuildTable;

final class TableOfCommissionersService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
