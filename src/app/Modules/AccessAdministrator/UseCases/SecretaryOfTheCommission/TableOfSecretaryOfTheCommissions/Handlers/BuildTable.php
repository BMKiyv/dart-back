<?php

namespace App\Modules\AccessAdministrator\UseCases\SecretaryOfTheCommission\TableOfSecretaryOfTheCommissions\Handlers;

use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\SecretaryOfTheCommission\Models\SecretaryOfTheCommission;
use App\Modules\AccessAdministrator\Presenters\SecretaryOfTheCommission\TableOfSecretaryOfTheCommissionsPresenter;
use App\Modules\AccessAdministrator\UseCases\SecretaryOfTheCommission\TableOfSecretaryOfTheCommissions\Sorts\SortsConfiguration;
use App\Modules\AccessAdministrator\UseCases\SecretaryOfTheCommission\TableOfSecretaryOfTheCommissions\Filters\FiltersConfiguration;

/**
 * @property SecretaryOfTheCommission $model
 */
final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new SecretaryOfTheCommission,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfSecretaryOfTheCommissionsPresenter::class);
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
