<?php

namespace App\Modules\AccessAdministrator\UseCases\EventLog\TableOfEventLog\Handlers;

use App\Modules\Core\Models\EventLog;
use App\Modules\Core\Presenter\EventLogPresenter;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\AccessAdministrator\UseCases\EventLog\TableOfEventLog\Sorts\SortsConfiguration;
use App\Modules\AccessAdministrator\UseCases\EventLog\TableOfEventLog\Filters\FiltersConfiguration;

/**
 * @property EventLog $model
 */
final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new EventLog,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(EventLogPresenter::class);
        $this->model->fieldsForSearchingAsBasic = [
            'username',
            'action',
            'ip',
            'date_time',
        ];
    }
}
