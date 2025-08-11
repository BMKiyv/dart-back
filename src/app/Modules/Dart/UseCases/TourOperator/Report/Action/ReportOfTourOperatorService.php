<?php

namespace App\Modules\Dart\UseCases\TourOperator\Report\Action;

use App\Modules\Dart\UseCases\TourOperator\Report\Action\Handlers\EditStatus\Approve;
use App\Modules\Dart\UseCases\TourOperator\Report\Action\Handlers\EditStatus\ReturnToRefinement;
use App\Modules\Dart\UseCases\TourOperator\Report\Action\Handlers\GetFlagIndicatingWhetherTheDARTAddedComment;

final class ReportOfTourOperatorService
{
    public function approve(string $reportUUID): void
    {
        (new Approve($reportUUID))->handle();
    }

    public function returnToRefinement(string $reportUUID): void
    {
        (new ReturnToRefinement($reportUUID))->handle();
    }

    public function getFlagIndicatingWhetherTheDARTAddedComment(string $reportUUID): bool
    {
        return (new GetFlagIndicatingWhetherTheDARTAddedComment($reportUUID))->handle();
    }
}
