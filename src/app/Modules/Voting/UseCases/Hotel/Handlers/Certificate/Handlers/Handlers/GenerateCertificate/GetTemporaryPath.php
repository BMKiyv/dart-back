<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\Certificate\Handlers\Handlers\GenerateCertificate;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Hotel;

final class GetTemporaryPath implements CaseHandler
{
    private Hotel $hotel;

    public function __construct(Hotel $hotel)
    {
        $this->hotel = $hotel;
    }

    public function handle(): string
    {
        return sys_get_temp_dir() . '/' . uniqid($this->hotel->getAttribute('uuid') . '.') . '.hotel_certificate.docx';
    }
}
