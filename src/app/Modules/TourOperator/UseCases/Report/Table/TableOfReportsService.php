<?php

namespace App\Modules\TourOperator\UseCases\Report\Table;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\TourOperator\UseCases\Report\Table\Handlers\BuildTable;
use App\Modules\TourOperator\UseCases\Report\Table\Handlers\GetFlagIndicatingWhetherTheUserHasADraft;
use App\Modules\TourOperator\UseCases\Report\Table\Handlers\GetFlagIndicatingWhetherTheUserCreatedAReportInTheCurrentPeriod;

final class TableOfReportsService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }

    public function getFlagIndicatingWhetherTheUserHasADraft(): bool
    {
        return (new GetFlagIndicatingWhetherTheUserHasADraft)->handle();
    }

    public function getFlagIndicatingWhetherTheUserCreatedAReportInTheCurrentPeriod(): bool
    {
        return (new GetFlagIndicatingWhetherTheUserCreatedAReportInTheCurrentPeriod)->handle();
    }
}
