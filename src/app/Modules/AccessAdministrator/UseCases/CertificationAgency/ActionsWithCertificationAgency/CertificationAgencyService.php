<?php

namespace App\Modules\AccessAdministrator\UseCases\CertificationAgency\ActionsWithCertificationAgency;

use App\Modules\Authorization\Models\User;
use App\Modules\AccessAdministrator\DTO\Users\CertificationAgency\UpdateCertificationAgencyDTO;
use App\Modules\AccessAdministrator\DTO\Users\CertificationAgency\CreateCertificationAgencyDTO;
use App\Modules\AccessAdministrator\UseCases\CertificationAgency\ActionsWithCertificationAgency\Handlers\CreateCertificationAgency;
use App\Modules\AccessAdministrator\UseCases\CertificationAgency\ActionsWithCertificationAgency\Handlers\UpdateCertificationAgency;

final class CertificationAgencyService
{
    public function create(CreateCertificationAgencyDTO $userDTO): User
    {
        return (new CreateCertificationAgency($userDTO))->handle();
    }

    public function update(UpdateCertificationAgencyDTO $userDTO): User
    {
        return (new UpdateCertificationAgency($userDTO))->handle();
    }
}
