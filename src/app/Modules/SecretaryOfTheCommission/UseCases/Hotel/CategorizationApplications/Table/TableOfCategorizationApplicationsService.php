<?php

namespace App\Modules\SecretaryOfTheCommission\UseCases\Hotel\CategorizationApplications\Table;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\SecretaryOfTheCommission\UseCases\Hotel\CategorizationApplications\Table\Handlers\BuildTable;

final class TableOfCategorizationApplicationsService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
