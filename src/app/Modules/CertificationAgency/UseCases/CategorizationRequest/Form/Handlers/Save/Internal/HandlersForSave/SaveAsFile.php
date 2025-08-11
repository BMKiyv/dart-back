<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\HandlersForSave;

use App\Modules\Hotel\Models\Categorization\CreatedForm\CriterionValue;

final class SaveAsFile extends BaseHandlerForSave
{
    public function handle(): void
    {
        $this->deletePreviousCriterionIfItExists();

        /** @var $criterionValue CriterionValue */
        $criterionValue = $this->categorizationApplication->criteria()->create(['categorization_criterion_uuid' => $this->criterionDTO->uuid]);

        $criterionValue->addMedia($this->criterionDTO->value)->toMediaCollection(CriterionValue::$nameOfMediaCollection);
    }
}
