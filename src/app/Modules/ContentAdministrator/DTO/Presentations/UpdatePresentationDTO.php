<?php

namespace App\Modules\ContentAdministrator\DTO\Presentations;

use Illuminate\Http\UploadedFile;
use App\Modules\Core\DTO\BaseModifiedDTO;

final class UpdatePresentationDTO extends BaseModifiedDTO
{
    public string $uuid;
    public string $title;
    public UploadedFile $attachment;
}
