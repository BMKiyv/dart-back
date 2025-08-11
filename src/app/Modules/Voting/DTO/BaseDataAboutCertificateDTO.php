<?php

namespace App\Modules\Voting\DTO;

use Illuminate\Support\Arr;
use App\Modules\Core\DTO\BaseDTO;
use Illuminate\Http\UploadedFile;

final class BaseDataAboutCertificateDTO extends BaseDTO
{
    public string $service_type;
    public ?string $notes = null;
    public string $registered_number;
    public string $certificate_term_start;
    public string $certificate_term_end;
    public string $certificate_validity;
    public string $grounds_for_granting;
    public string $categorization_application_uuid;
    public ?UploadedFile $attachment = null;

    public function getBaseData(): array
    {
        return Arr::except($this->toArray(), 'attachment');
    }
}
