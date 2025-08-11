<?php

namespace App\Modules\AccessAdministrator\UseCases\EventLog\TableOfEventLog\Handlers;

use App\Modules\Core\Models\EventLog;
use App\Modules\Core\UseCases\CaseHandler;

final class GetAllActionsForBuildingSelectFilter implements CaseHandler
{
    public function handle()
    {
        return (new EventLog)->disablePresenter()
            ->newQuery()
            ->select('action')
            ->distinct()
            ->get();
    }
}
