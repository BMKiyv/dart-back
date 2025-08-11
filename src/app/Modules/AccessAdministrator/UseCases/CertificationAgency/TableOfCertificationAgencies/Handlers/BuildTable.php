<?php

namespace App\Modules\AccessAdministrator\UseCases\CertificationAgency\TableOfCertificationAgencies\Handlers;

use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\CertificationAgency\Models\CertificationAgency;
use App\Modules\AccessAdministrator\Presenters\CertificationAgency\TableOfCertificationAgenciesPresenter;
use App\Modules\AccessAdministrator\UseCases\CertificationAgency\TableOfCertificationAgencies\Sorts\SortsConfiguration;
use App\Modules\AccessAdministrator\UseCases\CertificationAgency\TableOfCertificationAgencies\Filters\FiltersConfiguration;

/**
 * @property ContentAdministrator $model
 */
final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new CertificationAgency,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfCertificationAgenciesPresenter::class);
        $this->model->fieldsForSearchingAsBasic = [
            "full_name",
            "working_email",
            "phone",
            "edrpou",
            "created_at",
        ];
    }

    protected function prepareBuilder(): void
    {
        $this->builder->with('user');
    }
}
