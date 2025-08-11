<?php

namespace App\Modules\AccessAdministrator\UseCases\AccessAdministrator\TableOfAccessAdministrators\Handlers;

use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\AccessAdministrator\Models\AccessAdministrator;
use App\Modules\AccessAdministrator\Presenters\AccessAdministrator\TableOfAccessAdministratorsPresenter;
use App\Modules\AccessAdministrator\UseCases\AccessAdministrator\TableOfAccessAdministrators\Sorts\SortsConfiguration;
use App\Modules\AccessAdministrator\UseCases\AccessAdministrator\TableOfAccessAdministrators\Filters\FiltersConfiguration;

/**
 * @property AccessAdministrator $model
 */
final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new AccessAdministrator,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfAccessAdministratorsPresenter::class);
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
