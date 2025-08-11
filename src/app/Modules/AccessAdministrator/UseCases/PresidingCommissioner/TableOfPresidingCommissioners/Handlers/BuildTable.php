<?php

namespace App\Modules\AccessAdministrator\UseCases\PresidingCommissioner\TableOfPresidingCommissioners\Handlers;

use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\PresidingCommissioner\Models\PresidingCommissioner;
use App\Modules\AccessAdministrator\Presenters\PresidingCommissioner\TableOfPresidingCommissionersPresenter;
use App\Modules\AccessAdministrator\UseCases\PresidingCommissioner\TableOfPresidingCommissioners\Sorts\SortsConfiguration;
use App\Modules\AccessAdministrator\UseCases\PresidingCommissioner\TableOfPresidingCommissioners\Filters\FiltersConfiguration;

/**
 * @property PresidingCommissioner $model
 */
final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new PresidingCommissioner,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfPresidingCommissionersPresenter::class);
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
