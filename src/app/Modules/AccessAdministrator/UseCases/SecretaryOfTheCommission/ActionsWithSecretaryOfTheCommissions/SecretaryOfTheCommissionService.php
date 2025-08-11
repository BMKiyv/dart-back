<?php

namespace App\Modules\AccessAdministrator\UseCases\SecretaryOfTheCommission\ActionsWithSecretaryOfTheCommissions;

use App\Modules\Authorization\Models\User;
use App\Modules\AccessAdministrator\DTO\Users\SecretaryOfTheCommission\UpdateSecretaryOfTheCommissionDTO;
use App\Modules\AccessAdministrator\DTO\Users\SecretaryOfTheCommission\CreateSecretaryOfTheCommissionDTO;
use App\Modules\AccessAdministrator\UseCases\SecretaryOfTheCommission\ActionsWithSecretaryOfTheCommissions\Handlers\CreateSecretaryOfTheCommission;
use App\Modules\AccessAdministrator\UseCases\SecretaryOfTheCommission\ActionsWithSecretaryOfTheCommissions\Handlers\UpdateSecretaryOfTheCommission;

final class SecretaryOfTheCommissionService
{
    public function create(CreateSecretaryOfTheCommissionDTO $userDTO): User
    {
        return (new CreateSecretaryOfTheCommission($userDTO))->handle();
    }

    public function update(UpdateSecretaryOfTheCommissionDTO $userDTO): User
    {
        return (new UpdateSecretaryOfTheCommission($userDTO))->handle();
    }
}
