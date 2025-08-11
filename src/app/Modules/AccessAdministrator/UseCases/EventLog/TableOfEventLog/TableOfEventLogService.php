<?php

namespace App\Modules\AccessAdministrator\UseCases\EventLog\TableOfEventLog;

use Illuminate\Database\Eloquent\Collection;
use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\AccessAdministrator\UseCases\EventLog\TableOfEventLog\Handlers\BuildTable;
use App\Modules\AccessAdministrator\UseCases\EventLog\TableOfEventLog\Handlers\GetAllActionsForBuildingSelectFilter;

final class TableOfEventLogService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }

    public function getAllActionsForBuildingSelectFilter(): Collection
    {
        return (new GetAllActionsForBuildingSelectFilter)->handle();
    }
}
