<?php

namespace App\Modules\AccessAdministrator\UseCases\DeputyPresidingCommissioner\TableOfDeputyPresidingCommissioners\Handlers;

use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\DeputyPresidingCommissioner\Models\DeputyPresidingCommissioner;
use App\Modules\AccessAdministrator\Presenters\DeputyPresidingCommissioner\TableOfDeputyPresidingCommissionersPresenter;
use App\Modules\AccessAdministrator\UseCases\DeputyPresidingCommissioner\TableOfDeputyPresidingCommissioners\Sorts\SortsConfiguration;
use App\Modules\AccessAdministrator\UseCases\DeputyPresidingCommissioner\TableOfDeputyPresidingCommissioners\Filters\FiltersConfiguration;

/**
 * @property DeputyPresidingCommissioner $model
 */
final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new DeputyPresidingCommissioner,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfDeputyPresidingCommissionersPresenter::class);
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
