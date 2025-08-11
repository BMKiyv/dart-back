<?php

namespace App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers;

use App\Modules\ContentAdministrator\Models\TourismReport;
use App\Modules\Core\UseCases\CaseHandler;

final class GetURLOfTemplate implements CaseHandler
{
    private string $typeOfTourism;
    private int $year;
    private string $quarter;

    public function __construct(
        string $typeOfTourism,
        int    $year,
        string $quarter
    )
    {
        $this->typeOfTourism = $typeOfTourism;
        $this->year = $year;
        $this->quarter = $quarter;
    }

    public function handle(): string
    {
        /** @var $tourismReport ?TourismReport */
        $tourismReport = TourismReport::query()
            ->where('type', $this->typeOfTourism)
            ->where('year', $this->year)
            ->where('quarter', $this->quarter)
            ->first();

        if($tourismReport) {
            $url = $tourismReport->getFirstMedia(TourismReport::$nameOfMediaCollectionForTourismReport)->getFullUrl();
        } else {
            $url = config('tourism_report_template.url');
        }

        return $url;
    }
}
