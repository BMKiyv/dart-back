<?php

namespace App\Modules\AccessAdministrator\UseCases\ContentAdministrator\ActionsWithContentAdministrator;

use App\Modules\Authorization\Models\User;
use App\Modules\AccessAdministrator\DTO\Users\ContentAdministrator\UpdateContentAdministratorDTO;
use App\Modules\AccessAdministrator\DTO\Users\ContentAdministrator\CreateContentAdministratorDTO;
use App\Modules\AccessAdministrator\UseCases\ContentAdministrator\ActionsWithContentAdministrator\Handlers\CreateContentAdministrator;
use App\Modules\AccessAdministrator\UseCases\ContentAdministrator\ActionsWithContentAdministrator\Handlers\UpdateContentAdministrator;

final class ContentAdministratorService
{
    public function create(CreateContentAdministratorDTO $userDTO): User
    {
        return (new CreateContentAdministrator($userDTO))->handle();
    }

    public function update(UpdateContentAdministratorDTO $userDTO): User
    {
        return (new UpdateContentAdministrator($userDTO))->handle();
    }
}
