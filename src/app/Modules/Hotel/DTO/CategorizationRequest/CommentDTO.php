<?php

namespace App\Modules\Hotel\DTO\CategorizationRequest;

use App\Modules\Core\DTO\BaseDTO;

final class CommentDTO extends BaseDTO
{
    public ?string $user_uuid = null;
    public string $message;
    public string $criterion_uuid;
    public string $categorization_application_uuid;
}
