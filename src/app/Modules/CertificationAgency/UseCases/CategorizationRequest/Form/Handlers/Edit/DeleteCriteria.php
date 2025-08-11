<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Edit;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\CertificationAgency\DTO\CategorizationRequest\EditHotelCategorizationRequestDTO;

final class DeleteCriteria implements CaseHandler
{
    private EditHotelCategorizationRequestDTO $categorizationRequestDTO;

    public function __construct(EditHotelCategorizationRequestDTO $categorizationRequestDTO)
    {
        $this->categorizationRequestDTO = $categorizationRequestDTO;
    }

    public function handle(): void
    {
        $criteria = $this->categorizationRequestDTO->categorizationApplication->criteria()->whereIn('uuid', $this->categorizationRequestDTO->deleteCriterias);

        foreach ($criteria->cursor() as $criteria) {
            $criteria->delete();
        }
    }
}
