<?php

namespace App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers;

use App\Modules\ContentAdministrator\Models\TourismReportData;
use App\Modules\WebSite\DTO\RequestForStatisticsDTO;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Builder;

final class PrepareBaseSQLBuilder implements CaseHandler
{
    private RequestForStatisticsDTO $requestForStatisticsDTO;

    public function __construct(RequestForStatisticsDTO $requestForStatisticsDTO)
    {
        $this->requestForStatisticsDTO = $requestForStatisticsDTO;
    }

    public function handle(): Builder
    {
        return TourismReportData::query()
            ->where('tourism_report_data.type', $this->requestForStatisticsDTO->typeOfTourism)
            ->where('tourism_report_data.year', $this->requestForStatisticsDTO->year)
            ->where('tourism_report_data.quarter', $this->requestForStatisticsDTO->quarter)
            ->when($this->requestForStatisticsDTO->continents, function (Builder $builder) {
                $builder->whereHas('country.continent', function ($builder) {
                    $builder->whereIn('id', $this->requestForStatisticsDTO->continents);
                });
            })
            ->when($this->requestForStatisticsDTO->countries, function (Builder $builder) {
                $builder->whereIn('country_id', $this->requestForStatisticsDTO->countries);
            });
    }
}
