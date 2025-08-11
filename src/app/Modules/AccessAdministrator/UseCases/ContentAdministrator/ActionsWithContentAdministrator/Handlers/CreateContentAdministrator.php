<?php

namespace App\Modules\AccessAdministrator\UseCases\ContentAdministrator\ActionsWithContentAdministrator\Handlers;

use App\Modules\AccessAdministrator\DTO\Users\ContentAdministrator\CreateContentAdministratorDTO;
use App\Modules\AccessAdministrator\UseCases\BaseHandlers\BaseCreateUser;
use App\Modules\ContentAdministrator\Models\ContentAdministrator;
use App\Modules\Authorization\Models\User;

final class CreateContentAdministrator extends BaseCreateUser
{
    private CreateContentAdministratorDTO $userDTO;

    public function __construct(CreateContentAdministratorDTO $userDTO)
    {
        $this->userDTO = $userDTO;
    }

    public function handle(): User
    {
       $contentAdministrator = ContentAdministrator::create($this->userDTO->toArray());

       return $this->createUserModel($this->userDTO->getUserDTO(), $contentAdministrator);
    }
}
