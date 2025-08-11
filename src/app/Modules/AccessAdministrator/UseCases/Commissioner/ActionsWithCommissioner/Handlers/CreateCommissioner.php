<?php

namespace App\Modules\AccessAdministrator\UseCases\Commissioner\ActionsWithCommissioner\Handlers;

use App\Modules\AccessAdministrator\DTO\Users\Commissioner\CreateCommissionerDTO;
use App\Modules\AccessAdministrator\UseCases\BaseHandlers\BaseCreateUser;
use App\Modules\Commissioner\Models\Commissioner;
use App\Modules\Authorization\Models\User;

final class CreateCommissioner extends BaseCreateUser
{
    private CreateCommissionerDTO $userDTO;

    public function __construct(CreateCommissionerDTO $userDTO)
    {
        $this->userDTO = $userDTO;
    }

    public function handle(): User
    {
       $commissioner = Commissioner::create($this->userDTO->toArray());

       return $this->createUserModel($this->userDTO->getUserDTO(), $commissioner);
    }
}
