<?php

namespace App\Modules\AccessAdministrator\UseCases\DeputyPresidingCommissioner\ActionsWithDeputyPresidingCommissioner\Handlers;

use App\Modules\AccessAdministrator\DTO\Users\DeputyPresidingCommissioner\UpdateDeputyPresidingCommissionerDTO;
use App\Modules\DeputyPresidingCommissioner\Models\DeputyPresidingCommissioner;
use App\Modules\AccessAdministrator\UseCases\BaseHandlers\BaseCreateUser;
use App\Modules\Authorization\Models\User;

final class UpdateDeputyPresidingCommissioner extends BaseCreateUser
{
    private UpdateDeputyPresidingCommissionerDTO $userDTO;

    public function __construct(UpdateDeputyPresidingCommissionerDTO $userDTO)
    {
        $this->userDTO = $userDTO;
    }

    public function handle(): User
    {
        $deputyPresidingCommissioner = DeputyPresidingCommissioner::find($this->userDTO->uuid);
        $deputyPresidingCommissioner->update($this->userDTO->toArray());

        if (isset($this->userDTO->is_active)) {
            $deputyPresidingCommissioner->user->update(['is_active' => $this->userDTO->is_active]);
        }

        $deputyPresidingCommissioner->refresh();

        return $deputyPresidingCommissioner->user;
    }
}
