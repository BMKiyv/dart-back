<?php

namespace App\Modules\ContentAdministrator\DTO\ResearchFiles;

use App\Modules\Core\DTO\BaseDTO;
use Illuminate\Http\UploadedFile;

final class CreateResearchFileDTO extends BaseDTO
{
    public string $title;
    public string $type;
    public UploadedFile $attachment;
    public ?string $author_uuid = null;
}
