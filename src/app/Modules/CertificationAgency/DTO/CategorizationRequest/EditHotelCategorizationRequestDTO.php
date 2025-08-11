<?php

namespace App\Modules\CertificationAgency\DTO\CategorizationRequest;

use Ramsey\Uuid\Uuid;

final class EditHotelCategorizationRequestDTO extends SaveHotelCategorizationRequestDTO
{
    public string $categorizationApplicationUuid;

    /**
     * @param uuid[]
     */
    public array $deleteCriterias = [];

    /**
     * @param uuid[]
     */
    public array $deleteAttachments = [];

    // /**
    //  * @var \App\Modules\CertificationAgency\DTO\CategorizationRequest\Child\CriterionDTO[]
    //  */
    // public array $criterias = [];
}
