<?php

namespace App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\ContentAdministrator\Models\TourismReport;
use App\Modules\ContentAdministrator\Presenters\TourismReportPresenter;

final class GetTourismReports implements CaseHandler
{
    private string $typeOfTourism;

    public function __construct(string $typeOfTourism)
    {
        $this->typeOfTourism = $typeOfTourism;
    }

    public function handle(): Collection
    {
       return (new TourismReport)->setPresenterClass(TourismReportPresenter::class)
            ->newQuery()
            ->where('type', $this->typeOfTourism)
            ->orderByDesc('from_date')
            ->get();
    }
}
