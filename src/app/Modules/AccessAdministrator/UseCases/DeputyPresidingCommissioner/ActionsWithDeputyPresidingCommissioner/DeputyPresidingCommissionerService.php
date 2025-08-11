<?php

namespace App\Modules\AccessAdministrator\UseCases\DeputyPresidingCommissioner\ActionsWithDeputyPresidingCommissioner;

use App\Modules\Authorization\Models\User;
use App\Modules\AccessAdministrator\DTO\Users\DeputyPresidingCommissioner\UpdateDeputyPresidingCommissionerDTO;
use App\Modules\AccessAdministrator\DTO\Users\DeputyPresidingCommissioner\CreateDeputyPresidingCommissionerDTO;
use App\Modules\AccessAdministrator\UseCases\DeputyPresidingCommissioner\ActionsWithDeputyPresidingCommissioner\Handlers\CreateDeputyPresidingCommissioner;
use App\Modules\AccessAdministrator\UseCases\DeputyPresidingCommissioner\ActionsWithDeputyPresidingCommissioner\Handlers\UpdateDeputyPresidingCommissioner;

final class DeputyPresidingCommissionerService
{
    public function create(CreateDeputyPresidingCommissionerDTO $userDTO): User
    {
        return (new CreateDeputyPresidingCommissioner($userDTO))->handle();
    }

    public function update(UpdateDeputyPresidingCommissionerDTO $userDTO): User
    {
        return (new UpdateDeputyPresidingCommissioner($userDTO))->handle();
    }
}
