<?php

namespace App\Modules\CertificationAgency\DTO\CategorizationRequest;

use App\Modules\Core\DTO\BaseDTO;
use App\Modules\Core\DTO\SmartDTO;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

class SaveHotelCategorizationRequestDTO extends BaseDTO implements SmartDTO
{
    public ?CategorizationApplication $categorizationApplication = null;

    /**
     * @var \App\Modules\CertificationAgency\DTO\CategorizationRequest\Child\CriterionDTO[]
     */
    public array $criterias = [];

    public ?string $hotel_uuid;
}
