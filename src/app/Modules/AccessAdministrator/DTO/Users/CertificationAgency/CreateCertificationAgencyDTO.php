<?php

namespace App\Modules\AccessAdministrator\DTO\Users\CertificationAgency;

use App\Modules\AccessAdministrator\DTO\Users\Base\CreateUserDTO;
use App\Modules\Authorization\Models\User;

final class CreateCertificationAgencyDTO extends CreateUserDTO
{
    public string $role = User::ROLE_THE_CERTIFICATION_AGENCY;

    public string $full_name;
    public string $phone;
    public string $working_email;
    public string $edrpou;
}
