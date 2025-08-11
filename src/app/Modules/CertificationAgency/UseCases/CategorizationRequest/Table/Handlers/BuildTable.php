<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Table\Handlers;

use Illuminate\Support\Facades\Auth;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Table\Sorts\SortsConfiguration;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Table\Filters\FiltersConfiguration;
use App\Modules\CertificationAgency\Presenters\Categorization\TableOfCategorizationApplicationsPresenter;

final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new CategorizationApplication,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfCategorizationApplicationsPresenter::class);
    }

    protected function prepareBuilder(): void
    {
        $this->builder->where('certification_agency_uuid', Auth::id());
    }
}
