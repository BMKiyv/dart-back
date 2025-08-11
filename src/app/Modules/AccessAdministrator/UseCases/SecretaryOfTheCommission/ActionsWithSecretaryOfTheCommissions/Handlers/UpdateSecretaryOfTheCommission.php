<?php

namespace App\Modules\AccessAdministrator\UseCases\SecretaryOfTheCommission\ActionsWithSecretaryOfTheCommissions\Handlers;

use App\Modules\AccessAdministrator\DTO\Users\SecretaryOfTheCommission\UpdateSecretaryOfTheCommissionDTO;
use App\Modules\AccessAdministrator\UseCases\BaseHandlers\BaseCreateUser;
use App\Modules\SecretaryOfTheCommission\Models\SecretaryOfTheCommission;
use App\Modules\Authorization\Models\User;

final class UpdateSecretaryOfTheCommission extends BaseCreateUser
{
    private UpdateSecretaryOfTheCommissionDTO $userDTO;

    public function __construct(UpdateSecretaryOfTheCommissionDTO $userDTO)
    {
        $this->userDTO = $userDTO;
    }

    public function handle(): User
    {
        $secretaryOfTheCommission = SecretaryOfTheCommission::find($this->userDTO->uuid);
        $secretaryOfTheCommission->update($this->userDTO->toArray());

        if (isset($this->userDTO->is_active)) {
            $secretaryOfTheCommission->user->update(['is_active' => $this->userDTO->is_active]);
        }

        $secretaryOfTheCommission->refresh();

        return $secretaryOfTheCommission->user;
    }
}
