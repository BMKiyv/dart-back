<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\HandlersForSave;

final class SaveAsString extends BaseHandlerForSave
{
    public function handle(): void
    {
        $this->deletePreviousCriterionIfItExists();

        $this->categorizationApplication->criteria()->create([
            'categorization_criterion_uuid' => $this->criterionDTO->uuid,
            'value' => $this->criterionDTO->value,
        ]);
    }
}
