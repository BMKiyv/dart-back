<?php

namespace App\Modules\ContentAdministrator\DTO\Presentations;

use App\Modules\Core\DTO\BaseDTO;
use Illuminate\Http\UploadedFile;

final class CreatePresentationDTO extends BaseDTO
{
    public string $title;
    public UploadedFile $attachment;
    public ?string $author_uuid = null;
}
