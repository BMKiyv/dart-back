<?php

namespace App\Modules\AccessAdministrator\UseCases\AccessAdministrator\ActionsWithAccessAdministrator;

use App\Modules\Authorization\Models\User;
use App\Modules\AccessAdministrator\DTO\Users\AccessAdministrator\UpdateAccessAdministratorDTO;
use App\Modules\AccessAdministrator\DTO\Users\AccessAdministrator\CreateAccessAdministratorDTO;
use App\Modules\AccessAdministrator\UseCases\AccessAdministrator\ActionsWithAccessAdministrator\Handlers\CreateAccessAdministrator;
use App\Modules\AccessAdministrator\UseCases\AccessAdministrator\ActionsWithAccessAdministrator\Handlers\UpdateAccessAdministrator;

final class AccessAdministratorService
{
    public function create(CreateAccessAdministratorDTO $userDTO): User
    {
        return (new CreateAccessAdministrator($userDTO))->handle();
    }

    public function update(UpdateAccessAdministratorDTO $userDTO): User
    {
        return (new UpdateAccessAdministrator($userDTO))->handle();
    }
}
