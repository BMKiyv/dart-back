<?php

namespace App\Modules\AccessAdministrator\UseCases\SecretaryOfTheCommission\ActionsWithSecretaryOfTheCommissions\Handlers;

use App\Modules\AccessAdministrator\DTO\Users\SecretaryOfTheCommission\CreateSecretaryOfTheCommissionDTO;
use App\Modules\AccessAdministrator\UseCases\BaseHandlers\BaseCreateUser;
use App\Modules\SecretaryOfTheCommission\Models\SecretaryOfTheCommission;
use App\Modules\Authorization\Models\User;

final class CreateSecretaryOfTheCommission extends BaseCreateUser
{
    private CreateSecretaryOfTheCommissionDTO $userDTO;

    public function __construct(CreateSecretaryOfTheCommissionDTO $userDTO)
    {
        $this->userDTO = $userDTO;
    }

    public function handle(): User
    {
       $secretaryOfTheCommission = SecretaryOfTheCommission::create($this->userDTO->toArray());

       return $this->createUserModel($this->userDTO->getUserDTO(), $secretaryOfTheCommission);
    }
}
