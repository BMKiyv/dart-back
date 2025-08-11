<?php

namespace App\Modules\Dart\UseCases\TourOperator\Report\Table;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\Dart\UseCases\TourOperator\Report\Table\Handlers\BuildTable;

final class TableOfReportsService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
