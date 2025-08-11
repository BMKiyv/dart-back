<?php

namespace App\Modules\Hotel\DTO\CategorizationRequest;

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
}
