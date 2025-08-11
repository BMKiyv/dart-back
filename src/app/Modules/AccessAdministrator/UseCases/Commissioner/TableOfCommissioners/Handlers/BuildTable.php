<?php

namespace App\Modules\AccessAdministrator\UseCases\Commissioner\TableOfCommissioners\Handlers;

use App\Modules\Commissioner\Models\Commissioner;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\AccessAdministrator\Presenters\Commissioner\TableOfCommissionersPresenter;
use App\Modules\AccessAdministrator\UseCases\Commissioner\TableOfCommissioners\Sorts\SortsConfiguration;
use App\Modules\AccessAdministrator\UseCases\Commissioner\TableOfCommissioners\Filters\FiltersConfiguration;

/**
 * @property Commissioner $model
 */
final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new Commissioner,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfCommissionersPresenter::class);
        $this->model->fieldsForSearchingAsBasic = [
            "full_name",
            "created_at",
            "position",
            "working_phone_number",
        ];
    }

    protected function prepareBuilder(): void
    {
        $this->builder->with('user');
    }
}
