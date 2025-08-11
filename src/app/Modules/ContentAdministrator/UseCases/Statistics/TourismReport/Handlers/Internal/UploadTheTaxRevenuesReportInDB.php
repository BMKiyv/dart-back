<?php

namespace App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\Internal;

use App\Modules\ContentAdministrator\DTO\QuarterlyReportDTO;
use App\Modules\ContentAdministrator\Models\TourismReport;
use App\Modules\Core\UseCases\CaseHandler;

final class UploadTheTaxRevenuesReportInDB implements CaseHandler
{
    private QuarterlyReportDTO $quarterlyReportDTO;

    public function __construct(QuarterlyReportDTO $quarterlyReportDTO)
    {
        $this->quarterlyReportDTO = $quarterlyReportDTO;
    }

    public function handle(): void
    {
      /** @var $tourismReport TourismReport */
      $report = TourismReport::firstOrCreate($this->quarterlyReportDTO->getUniqueValues());

      $rawReportData = $this->quarterlyReportDTO->rawReportData;

      foreach ($rawReportData as $reportData) {

          $row = [
            "report_uuid" => $report->uuid,
            "state_katottg" => $reportData['state_katottg'],
            "types_tourism_activity_id" => $reportData['types_tourism_activity_id'],
            "taxpayer_type_id" => $reportData['taxpayer_type_id'],
            "taxpayers_paid_count" => $reportData['taxpayers_paid_count'],
            "sum" => $reportData['sum'] * 1000,
            "quarter" => $report->quarter,
            "year" => $report->year,
            "from_date" => $report->from_date,
            "to_date" => $report->to_date,
            "date_of_receipt" => $reportData['date_of_receipt'],
          ];

          $report->taxRevenuesData()->updateOrCreate($row);
        }

        $report->clearMediaCollection(TourismReport::$nameOfMediaCollectionForTourismReport);
        $report->addMedia($this->quarterlyReportDTO->tourismReport)->toMediaCollection(TourismReport::$nameOfMediaCollectionForTourismReport);
    }
}
