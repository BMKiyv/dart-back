<?php

namespace App\Modules\AccessAdministrator\UseCases\DeputyPresidingCommissioner\TableOfDeputyPresidingCommissioners;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\AccessAdministrator\UseCases\DeputyPresidingCommissioner\TableOfDeputyPresidingCommissioners\Handlers\BuildTable;

final class TableOfDeputyPresidingCommissionersService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
