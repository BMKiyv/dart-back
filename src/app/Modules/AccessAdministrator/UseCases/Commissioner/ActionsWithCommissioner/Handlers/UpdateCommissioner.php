<?php

namespace App\Modules\AccessAdministrator\UseCases\Commissioner\ActionsWithCommissioner\Handlers;

use App\Modules\AccessAdministrator\DTO\Users\Commissioner\UpdateCommissionerDTO;
use App\Modules\AccessAdministrator\UseCases\BaseHandlers\BaseCreateUser;
use App\Modules\Commissioner\Models\Commissioner;
use App\Modules\Authorization\Models\User;

final class UpdateCommissioner extends BaseCreateUser
{
    private UpdateCommissionerDTO $userDTO;

    public function __construct(UpdateCommissionerDTO $userDTO)
    {
        $this->userDTO = $userDTO;
    }

    public function handle(): User
    {
        $commissioner = Commissioner::find($this->userDTO->uuid);
        $commissioner->update($this->userDTO->toArray());

        if (isset($this->userDTO->is_active)) {
            $commissioner->user->update(['is_active' => $this->userDTO->is_active]);
        }

        $commissioner->refresh();

        return $commissioner->user;
    }
}
