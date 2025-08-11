<?php

namespace App\Modules\AccessAdministrator\UseCases\Dart\TableOfDarts\Handlers;

use App\Modules\Dart\Models\Dart;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\AccessAdministrator\Presenters\Dart\TableOfDartsPresenter;
use App\Modules\AccessAdministrator\UseCases\Dart\TableOfDarts\Sorts\SortsConfiguration;
use App\Modules\AccessAdministrator\UseCases\Dart\TableOfDarts\Filters\FiltersConfiguration;

/**
 * @property Dart $model
 */
final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new Dart,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfDartsPresenter::class);
        $this->model->fieldsForSearchingAsBasic = [
            "full_name",
            "position",
            "created_at",
            "working_phone_number",
        ];
    }
}
