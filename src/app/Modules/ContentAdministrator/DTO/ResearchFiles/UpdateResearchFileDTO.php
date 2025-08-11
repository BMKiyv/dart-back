<?php

namespace App\Modules\ContentAdministrator\DTO\ResearchFiles;

use Illuminate\Http\UploadedFile;
use App\Modules\Core\DTO\BaseModifiedDTO;

final class UpdateResearchFileDTO extends BaseModifiedDTO
{
    public string $uuid;
    public string $title;
    public string $type;
    public UploadedFile $attachment;
}
