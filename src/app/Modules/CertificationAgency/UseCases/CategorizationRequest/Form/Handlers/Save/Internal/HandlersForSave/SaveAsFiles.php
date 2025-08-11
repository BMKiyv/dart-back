<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\HandlersForSave;

use App\Modules\Core\Models\Media;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CriterionValue;

final class SaveAsFiles extends BaseHandlerForSave
{
    public function handle(): void
    {
        /** @var $criterionValue CriterionValue */
        $criterionValue = $this->categorizationApplication->criteria()->firstOrCreate(['categorization_criterion_uuid' => $this->criterionDTO->uuid]);

        foreach ($this->criterionDTO->value as $attachment) {

            $this->deletePreviousFileIfItExists($attachment);

            $criterionValue->addMedia($attachment['attachment'])->toMediaCollection(CriterionValue::$nameOfMediaCollection);
        }
    }

    private function deletePreviousFileIfItExists(array $attachment): void
    {
        if(isset($attachment['uuid'])) {
            Media::find($attachment['uuid'])->delete();
        }
    }
}
