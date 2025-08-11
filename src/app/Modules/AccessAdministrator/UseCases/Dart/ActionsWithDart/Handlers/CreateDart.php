<?php

namespace App\Modules\AccessAdministrator\UseCases\Dart\ActionsWithDart\Handlers;

use App\Modules\AccessAdministrator\DTO\Users\Dart\CreateDartDTO;
use App\Modules\AccessAdministrator\UseCases\BaseHandlers\BaseCreateUser;
use App\Modules\Dart\Models\Dart;
use App\Modules\Authorization\Models\User;

final class CreateDart extends BaseCreateUser
{
    private CreateDartDTO $userDTO;

    public function __construct(CreateDartDTO $userDTO)
    {
        $this->userDTO = $userDTO;
    }

    public function handle(): User
    {
       $dart = Dart::create($this->userDTO->toArray());

       return $this->createUserModel($this->userDTO->getUserDTO(), $dart);
    }
}
