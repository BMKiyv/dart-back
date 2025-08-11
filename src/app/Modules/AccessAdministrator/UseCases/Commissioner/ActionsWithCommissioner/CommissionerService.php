<?php

namespace App\Modules\AccessAdministrator\UseCases\Commissioner\ActionsWithCommissioner;

use App\Modules\Authorization\Models\User;
use App\Modules\AccessAdministrator\DTO\Users\Commissioner\UpdateCommissionerDTO;
use App\Modules\AccessAdministrator\DTO\Users\Commissioner\CreateCommissionerDTO;
use App\Modules\AccessAdministrator\UseCases\Commissioner\ActionsWithCommissioner\Handlers\CreateCommissioner;
use App\Modules\AccessAdministrator\UseCases\Commissioner\ActionsWithCommissioner\Handlers\UpdateCommissioner;

final class CommissionerService
{
    public function create(CreateCommissionerDTO $userDTO): User
    {
        return (new CreateCommissioner($userDTO))->handle();
    }

    public function update(UpdateCommissionerDTO $userDTO): User
    {
        return (new UpdateCommissioner($userDTO))->handle();
    }
}
