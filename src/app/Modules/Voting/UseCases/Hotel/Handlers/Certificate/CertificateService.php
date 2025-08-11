<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\Certificate;

use App\Modules\Voting\DTO\BaseDataAboutCertificateDTO;
use App\Modules\Voting\UseCases\Hotel\Handlers\Certificate\Handlers\Handlers\GetInitialDataAboutCertificate;
use App\Modules\Voting\UseCases\Hotel\Handlers\Certificate\Handlers\Handlers\SaveDataAboutCertificate;

final class CertificateService
{
    public function getInitialDataAboutCertificate(string $categorizationApplicationUUID): array
    {
        return (new GetInitialDataAboutCertificate($categorizationApplicationUUID))->handle();
    }

    public function saveDataAboutCertificate(BaseDataAboutCertificateDTO $certificateDTO): void
    {
        (new SaveDataAboutCertificate($certificateDTO))->handle();
    }
}
