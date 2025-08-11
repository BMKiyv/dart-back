<?php

namespace App\Modules\ContentAdministrator\DTO\News;

use App\Modules\Core\DTO\BaseDTO;
use Illuminate\Http\UploadedFile;

final class CreateNewsDTO extends BaseDTO
{
    protected UploadedFile $image;
    public string $name;
    public string $text;
    public bool $main;
    public array $tags = [];
    public ?string $author_uuid = null;

    public function getDataExceptImage(): array
    {
        return $this->getPublicProperties();
    }

    /**
     * @return UploadedFile
     */
    public function getImage(): UploadedFile
    {
        return $this->image;
    }
}
