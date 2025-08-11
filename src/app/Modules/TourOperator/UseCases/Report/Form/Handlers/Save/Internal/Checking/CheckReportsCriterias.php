<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\Save\Internal\Checking;

use Illuminate\Support\Facades\Validator;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\DTO\Report\SaveReportDTO;
use App\Modules\TourOperator\DTO\Report\Child\CriterionDTO;
use App\Modules\TourOperator\Models\Report\ReportCriterion;

final class CheckReportsCriterias implements CaseHandler
{
    private SaveReportDTO $reportDTO;

    public function __construct(SaveReportDTO $reportDTO)
    {
        $this->reportDTO = $reportDTO;
    }

    public function handle(): SaveReportDTO
    {
        foreach ($this->reportDTO->criterias as $criterion) {
            $parametersOfCriterion = ReportCriterion::where('uuid', $criterion->uuid)->first();
            $criterion->type = $parametersOfCriterion->type;

            $this->validateTheCriterion($criterion, $parametersOfCriterion->validation);
        }

        return $this->reportDTO;
    }

    private function validateTheCriterion(CriterionDTO $criterion, array $validationRules): void
    {
        $data['criterias'][$criterion->uuid]['value'] = $criterion->value;

        Validator::make($data, $this->prepareValidationRules($criterion, $validationRules))->validate();
    }

    private function prepareValidationRules(CriterionDTO $criterion, array $validationRules): array
    {
        $nameOfColumn = "criterias.{$criterion->uuid}.value";

        $rules = [
            'text' => [
                $nameOfColumn => $validationRules
            ],
            'textarea' => [
                $nameOfColumn => $validationRules
            ],
            'rating' => [
                $nameOfColumn => $validationRules
            ],
            'switcher' => [
                $nameOfColumn => $validationRules
            ],
            'number' => [
                $nameOfColumn => $validationRules
            ],
            'select' => [
                $nameOfColumn => 'array',
                "$nameOfColumn.*" => array_merge($validationRules, [
                    'exists:tour_operator_report_criterion_select_options,uuid'
                ])
            ],
            'image' => [
                $nameOfColumn => $validationRules
            ],
            'images' => [
                $nameOfColumn => 'array',
                "$nameOfColumn.*" => 'array',
                "$nameOfColumn.*.attachment" => $validationRules,
                "$nameOfColumn.*.uuid" => ['uuid', 'exists:media,id']
            ],
            'file' => [
                $nameOfColumn => $validationRules
            ],
            'files' => [
                $nameOfColumn => 'array',
                "$nameOfColumn.*" => 'array',
                "$nameOfColumn.*.attachment" => $validationRules,
                "$nameOfColumn.*.uuid" => ['uuid', 'exists:media,id']
            ],
        ];

        return $rules[$criterion->type];
    }
}
