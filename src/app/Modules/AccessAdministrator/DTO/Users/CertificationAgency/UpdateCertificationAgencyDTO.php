<?php

namespace App\Modules\AccessAdministrator\DTO\Users\CertificationAgency;

use App\Modules\AccessAdministrator\DTO\Users\Base\UpdateUserDTO;

final class UpdateCertificationAgencyDTO extends UpdateUserDTO
{
    public string $uuid;
    public string $full_name;
    public string $edrpou;
    public string $phone;
    public string $working_email;
    public bool $is_active;
}
