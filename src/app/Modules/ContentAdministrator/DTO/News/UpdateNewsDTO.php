<?php

namespace App\Modules\ContentAdministrator\DTO\News;

use App\Modules\Core\DTO\BaseModifiedDTO;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;

final class UpdateNewsDTO extends BaseModifiedDTO
{
    public string $uuid;
    public UploadedFile $image;
    public string $name;
    public string $text;
    public bool $main;
    public array $tags;
    public ?string $author_uuid = null;

    public function getDataExceptImage(): array
    {
        return Arr::except($this->toArray(), 'image');
    }
}
