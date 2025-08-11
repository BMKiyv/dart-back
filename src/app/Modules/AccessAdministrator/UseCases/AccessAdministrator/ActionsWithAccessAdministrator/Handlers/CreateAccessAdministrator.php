<?php

namespace App\Modules\AccessAdministrator\UseCases\AccessAdministrator\ActionsWithAccessAdministrator\Handlers;

use App\Modules\AccessAdministrator\DTO\Users\AccessAdministrator\CreateAccessAdministratorDTO;
use App\Modules\AccessAdministrator\UseCases\BaseHandlers\BaseCreateUser;
use App\Modules\AccessAdministrator\Models\AccessAdministrator;
use App\Modules\Authorization\Models\User;

final class CreateAccessAdministrator extends BaseCreateUser
{
    private CreateAccessAdministratorDTO $userDTO;

    public function __construct(CreateAccessAdministratorDTO $userDTO)
    {
        $this->userDTO = $userDTO;
    }

    public function handle(): User
    {
       $accessAdministrator = AccessAdministrator::create($this->userDTO->toArray());

       return $this->createUserModel($this->userDTO->getUserDTO(), $accessAdministrator);
    }
}
