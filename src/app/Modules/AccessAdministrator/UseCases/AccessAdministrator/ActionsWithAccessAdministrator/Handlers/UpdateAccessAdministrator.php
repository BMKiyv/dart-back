<?php

namespace App\Modules\AccessAdministrator\UseCases\AccessAdministrator\ActionsWithAccessAdministrator\Handlers;

use App\Modules\AccessAdministrator\DTO\Users\AccessAdministrator\UpdateAccessAdministratorDTO;
use App\Modules\AccessAdministrator\UseCases\BaseHandlers\BaseCreateUser;
use App\Modules\AccessAdministrator\Models\AccessAdministrator;
use App\Modules\Authorization\Models\User;

final class UpdateAccessAdministrator extends BaseCreateUser
{
    private UpdateAccessAdministratorDTO $userDTO;

    public function __construct(UpdateAccessAdministratorDTO $userDTO)
    {
        $this->userDTO = $userDTO;
    }

    public function handle(): User
    {
        $accessAdministrator = AccessAdministrator::find($this->userDTO->uuid);
        $accessAdministrator->update($this->userDTO->toArray());

        if (isset($this->userDTO->is_active)) {
            $accessAdministrator->user->update(['is_active' => $this->userDTO->is_active]);
        }

        $accessAdministrator->refresh();

        return $accessAdministrator->user;
    }
}
