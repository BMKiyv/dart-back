<?php

namespace App\Modules\AccessAdministrator\UseCases\CertificationAgency\ActionsWithCertificationAgency\Handlers;

use App\Modules\AccessAdministrator\DTO\Users\CertificationAgency\CreateCertificationAgencyDTO;
use App\Modules\AccessAdministrator\UseCases\BaseHandlers\BaseCreateUser;
use App\Modules\CertificationAgency\Models\CertificationAgency;
use App\Modules\Authorization\Models\User;

final class CreateCertificationAgency extends BaseCreateUser
{
    private CreateCertificationAgencyDTO $userDTO;

    public function __construct(CreateCertificationAgencyDTO $userDTO)
    {
        $this->userDTO = $userDTO;
    }

    public function handle(): User
    {
       $certificationAgency = CertificationAgency::create($this->userDTO->toArray());

       return $this->createUserModel($this->userDTO->getUserDTO(), $certificationAgency);
    }
}
