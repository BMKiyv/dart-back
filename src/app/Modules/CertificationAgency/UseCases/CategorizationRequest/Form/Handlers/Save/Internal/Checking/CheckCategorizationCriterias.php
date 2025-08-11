<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\Checking;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\CertificationAgency\DTO\CategorizationRequest\Child\CriterionDTO;
use App\Modules\Hotel\Models\Categorization\CategorizationCriterion;
use App\Modules\CertificationAgency\DTO\CategorizationRequest\SaveHotelCategorizationRequestDTO;

final class CheckCategorizationCriterias implements CaseHandler
{
    private SaveHotelCategorizationRequestDTO $categorizationRequestDTO;

    /**
     * @var \App\Modules\CertificationAgency\DTO\CategorizationRequest\Child\CriterionDTO[]
     */
    public $criterion;

    public function __construct(SaveHotelCategorizationRequestDTO $categorizationRequestDTO)
    {
        $this->categorizationRequestDTO = $categorizationRequestDTO;
    }

    public function handle(): SaveHotelCategorizationRequestDTO
    {
        foreach ($this->categorizationRequestDTO->criterias as $criterion) {
            $parametersOfCriterion = CategorizationCriterion::where('uuid', $criterion->uuid)->first();
            $criterion->type = $parametersOfCriterion->type;

            $this->validateTheCriterion($criterion, $parametersOfCriterion->validation);
        }

        return $this->categorizationRequestDTO;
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
                    'exists:hotel_categorization_criterion_select_options,uuid'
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
