<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Edit;

use App\Modules\Core\Models\Media;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CriterionValue;
use App\Modules\CertificationAgency\DTO\CategorizationRequest\EditHotelCategorizationRequestDTO;

final class DeleteAttachments implements CaseHandler
{
    private EditHotelCategorizationRequestDTO $categorizationRequestDTO;

    public function __construct(EditHotelCategorizationRequestDTO $categorizationRequestDTO)
    {
        $this->categorizationRequestDTO = $categorizationRequestDTO;
    }

    public function handle(): void
    {
        $attachments = Media::query()
            ->whereIn('model_id', $this->categorizationRequestDTO->categorizationApplication->criteria()->pluck('uuid'))
            ->whereIn((new Media)->getKeyName(), $this->categorizationRequestDTO->deleteAttachments);

        foreach ($attachments->cursor() as $attachment) {
            $this->removeCriterionIfThisSingleAttachment($attachment, $attachment->model);

            $attachment->delete();
        }
    }

    private function removeCriterionIfThisSingleAttachment(Media $attachment, CriterionValue $criterion): void
    {
        if($criterion->media->count() === 1) {
            $attachment->model->delete();
        }
    }
}
