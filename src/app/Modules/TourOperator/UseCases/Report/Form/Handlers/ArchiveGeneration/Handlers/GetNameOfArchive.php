<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\ArchiveGeneration\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;

final class GetNameOfArchive implements CaseHandler
{
    private Report $report;

    public function __construct(Report $report)
    {
        $this->report = $report;
    }

    public function handle(): string
    {
        $hotel = $this->report->getRelationValue('tourOperator');

        return "Матеріали_туроператора_'{$hotel->getAttribute('name_of_legal_entity')}'.zip";
    }
}
