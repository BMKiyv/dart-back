<?php

namespace App\Modules\AccessAdministrator\UseCases\TourOperator\TableOfTourOperators;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\AccessAdministrator\UseCases\TourOperator\TableOfTourOperators\Handlers\BuildTable;

final class TableOfTourOperatorsService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
