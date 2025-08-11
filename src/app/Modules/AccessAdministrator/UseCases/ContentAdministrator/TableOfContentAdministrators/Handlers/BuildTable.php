<?php

namespace App\Modules\AccessAdministrator\UseCases\ContentAdministrator\TableOfContentAdministrators\Handlers;

use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\ContentAdministrator\Models\ContentAdministrator;
use App\Modules\AccessAdministrator\Presenters\ContentAdministrator\TableOfContentAdministratorsPresenter;
use App\Modules\AccessAdministrator\UseCases\ContentAdministrator\TableOfContentAdministrators\Sorts\SortsConfiguration;
use App\Modules\AccessAdministrator\UseCases\ContentAdministrator\TableOfContentAdministrators\Filters\FiltersConfiguration;

/**
 * @property ContentAdministrator $model
 */
final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new ContentAdministrator,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfContentAdministratorsPresenter::class);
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
