<?php

namespace App\Modules\ContentAdministrator\UseCases\Statistics\TableOfTourismReports;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\ContentAdministrator\UseCases\Statistics\TableOfTourismReports\Handlers\BuildTable;

final class TableOfTourismReportsService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
