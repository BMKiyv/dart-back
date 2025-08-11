<?php

namespace App\Modules\CertificationAgency\DTO\CategorizationRequest\Child;

use App\Modules\Core\DTO\BaseDTO;

final class CriterionDTO extends BaseDTO
{
    public string $uuid;
    public $value;
    public ?string $type;
    // public ?string $hotel_uuid;
}
