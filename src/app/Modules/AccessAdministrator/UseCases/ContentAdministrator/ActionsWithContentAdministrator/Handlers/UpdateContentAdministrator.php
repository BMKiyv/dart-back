<?php

namespace App\Modules\AccessAdministrator\UseCases\ContentAdministrator\ActionsWithContentAdministrator\Handlers;

use App\Modules\AccessAdministrator\DTO\Users\ContentAdministrator\UpdateContentAdministratorDTO;
use App\Modules\AccessAdministrator\UseCases\BaseHandlers\BaseCreateUser;
use App\Modules\ContentAdministrator\Models\ContentAdministrator;
use App\Modules\Authorization\Models\User;

final class UpdateContentAdministrator extends BaseCreateUser
{
    private UpdateContentAdministratorDTO $userDTO;

    public function __construct(UpdateContentAdministratorDTO $userDTO)
    {
        $this->userDTO = $userDTO;
    }

    public function handle(): User
    {
        $contentAdministrator = ContentAdministrator::find($this->userDTO->uuid);
        $contentAdministrator->update($this->userDTO->toArray());

        if (isset($this->userDTO->is_active)) {
            $contentAdministrator->user->update(['is_active' => $this->userDTO->is_active]);
        }

        $contentAdministrator->refresh();

        return $contentAdministrator->user;
    }
}
