<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\Save\Internal\Checking;

use Illuminate\Support\Collection;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\TourOperator\DTO\Report\SaveReportDTO;
use App\Modules\TourOperator\Models\Report\ReportCriterion;

final class CheckIfAllCriteriaAreFilled implements CaseHandler
{
    private SaveReportDTO $reportDTO;

    public function __construct(SaveReportDTO $reportDTO)
    {
        $this->reportDTO = $reportDTO;
    }

    public function handle(): void
    {
        $criteriaFromRequest = Collection::make($this->reportDTO->criterias)->pluck('uuid')->toArray();

        $numberOfCompletedCriteria = ReportCriterion::whereIn('uuid', $criteriaFromRequest)->whereRaw('validation ?? ?', ['required'])->count();
        $numberOfAllRequiredCriteriaForCreatingRequest = ReportCriterion::query()->whereRaw('validation ?? ?', ['required'])->count();

        if($numberOfCompletedCriteria !== $numberOfAllRequiredCriteriaForCreatingRequest) {
            (new FormRequest)->throwValidationException(['criteria' => 'All required criteria must be filled!']);
        }
    }
}
