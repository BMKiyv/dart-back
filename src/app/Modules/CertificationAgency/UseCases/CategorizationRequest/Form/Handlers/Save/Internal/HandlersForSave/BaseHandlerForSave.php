<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\HandlersForSave;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\CertificationAgency\DTO\CategorizationRequest\Child\CriterionDTO;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

abstract class BaseHandlerForSave implements CaseHandler
{
    protected CriterionDTO $criterionDTO;
    protected CategorizationApplication $categorizationApplication;

    public function __construct(CategorizationApplication $categorizationApplication, CriterionDTO $criterionDTO)
    {
        $this->criterionDTO = $criterionDTO;
        $this->categorizationApplication = $categorizationApplication;
    }

    protected function deletePreviousCriterionIfItExists(): void
    {
        $previousCriterion = $this->categorizationApplication->criteria()
            ->where('categorization_criterion_uuid', $this->criterionDTO->uuid)
            ->first();

        if($previousCriterion) {
            $previousCriterion->delete();
        }
    }
}
