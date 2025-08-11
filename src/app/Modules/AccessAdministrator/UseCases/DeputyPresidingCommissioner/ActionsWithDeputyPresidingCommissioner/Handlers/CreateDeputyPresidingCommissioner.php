<?php

namespace App\Modules\AccessAdministrator\UseCases\DeputyPresidingCommissioner\ActionsWithDeputyPresidingCommissioner\Handlers;

use App\Modules\AccessAdministrator\DTO\Users\DeputyPresidingCommissioner\CreateDeputyPresidingCommissionerDTO;
use App\Modules\AccessAdministrator\UseCases\BaseHandlers\BaseCreateUser;
use App\Modules\DeputyPresidingCommissioner\Models\DeputyPresidingCommissioner;
use App\Modules\Authorization\Models\User;

final class CreateDeputyPresidingCommissioner extends BaseCreateUser
{
    private CreateDeputyPresidingCommissionerDTO $userDTO;

    public function __construct(CreateDeputyPresidingCommissionerDTO $userDTO)
    {
        $this->userDTO = $userDTO;
    }

    public function handle(): User
    {
        $deputyPresidingCommissioner = DeputyPresidingCommissioner::create($this->userDTO->toArray());

       return $this->createUserModel($this->userDTO->getUserDTO(), $deputyPresidingCommissioner);
    }
}
