<?php

namespace App\Modules\ContentAdministrator\UseCases\Statistics\TableOfTourismReports\Handlers;

use App\Modules\ContentAdministrator\Models\TourismReport;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\ContentAdministrator\Presenters\TableOfTourismReports;
use App\Modules\ContentAdministrator\UseCases\Statistics\TableOfTourismReports\Sorts\SortsConfiguration;
use App\Modules\ContentAdministrator\UseCases\Statistics\TableOfTourismReports\Filters\FiltersConfiguration;

final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new TourismReport,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfTourismReports::class);
    }

    protected function prepareBuilder(): void
    {
        $this->builder->distinct('type');
        $this->builder->orderBy('type');
        $this->builder->latest('from_date');
    }
}
