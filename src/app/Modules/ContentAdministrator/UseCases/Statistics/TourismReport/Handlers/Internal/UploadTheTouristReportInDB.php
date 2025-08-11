<?php

namespace App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\Internal;

use App\Modules\ContentAdministrator\DTO\QuarterlyReportDTO;
use App\Modules\ContentAdministrator\Models\TourismReport;
use App\Modules\Core\UseCases\CaseHandler;

final class UploadTheTouristReportInDB implements CaseHandler
{
    private QuarterlyReportDTO $quarterlyReportDTO;

    public function __construct(QuarterlyReportDTO $quarterlyReportDTO)
    {
        $this->quarterlyReportDTO = $quarterlyReportDTO;
    }

    public function handle(): void
    {
        /** @var $tourismReport TourismReport */
        $tourismReport = TourismReport::firstOrCreate($this->quarterlyReportDTO->getUniqueValues());

        $rawReportData = $this->quarterlyReportDTO->rawReportData;

        foreach ($rawReportData as $reportData) {
            $numberOfTourists = $reportData['number_of_tourists'];
            $countryID = $reportData['country_id'];

            $baseReportData = array_merge(['country_id' => $countryID], $this->quarterlyReportDTO->getUniqueValues());

            $growthPercentage = (new CalculateGrowthPercentage(
                $this->quarterlyReportDTO->type,
                clone($this->quarterlyReportDTO->fromDate),
                $numberOfTourists,
            ))->setCountries([$countryID])->handle();

            $tourismReport->data()->updateOrCreate(
                $baseReportData,
                [
                    'number_of_tourists' => $numberOfTourists,
                    'growth_percentage' => $growthPercentage,
                ],
            );
        }

        $tourismReport->clearMediaCollection(TourismReport::$nameOfMediaCollectionForTourismReport);
        $tourismReport->addMedia($this->quarterlyReportDTO->tourismReport)->toMediaCollection(TourismReport::$nameOfMediaCollectionForTourismReport);
    }
}
