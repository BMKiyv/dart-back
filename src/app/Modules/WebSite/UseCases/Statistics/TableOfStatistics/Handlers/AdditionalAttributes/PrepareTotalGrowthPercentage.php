<?php

namespace App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\AdditionalAttributes;

use App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\Internal\CalculateGrowthPercentage;
use App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\Internal\PrepareDatePeriod;
use App\Modules\WebSite\DTO\RequestForStatisticsDTO;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

final class PrepareTotalGrowthPercentage extends BaseHandler
{
    private int $totalNumberOfTourists;

    public function __construct(Builder $builder, RequestForStatisticsDTO $requestForStatisticsDTO, int $totalNumberOfTourists)
    {
        $this->builder = $builder;
        $this->totalNumberOfTourists = $totalNumberOfTourists;
        $this->requestForStatisticsDTO = $requestForStatisticsDTO;
    }

    public function handle(): ?string
    {
        $existsReport = $this->builder->exists();

        if ($existsReport) {
            $totalGrowthPercentage = (new CalculateGrowthPercentage(
                $this->requestForStatisticsDTO->typeOfTourism,
                Carbon::now()->setYear($this->requestForStatisticsDTO->year)->setMonth(PrepareDatePeriod::getFirstMonthBasedOnQuarter($this->requestForStatisticsDTO->quarter))->startOfQuarter(),
                $this->totalNumberOfTourists
            ))
                ->setCountries($this->requestForStatisticsDTO->countries)
                ->setContinents($this->requestForStatisticsDTO->continents)
                ->handle();
        } else {
            $totalGrowthPercentage = null;
        }

        return $totalGrowthPercentage;
    }
}
