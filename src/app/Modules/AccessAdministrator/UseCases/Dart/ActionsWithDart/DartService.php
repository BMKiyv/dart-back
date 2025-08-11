<?php

namespace App\Modules\AccessAdministrator\UseCases\Dart\ActionsWithDart;

use App\Modules\Authorization\Models\User;
use App\Modules\AccessAdministrator\DTO\Users\Dart\UpdateDartDTO;
use App\Modules\AccessAdministrator\DTO\Users\Dart\CreateDartDTO;
use App\Modules\AccessAdministrator\UseCases\Dart\ActionsWithDart\Handlers\CreateDart;
use App\Modules\AccessAdministrator\UseCases\Dart\ActionsWithDart\Handlers\UpdateDart;

final class DartService
{
    public function create(CreateDartDTO $userDTO): User
    {
        return (new CreateDart($userDTO))->handle();
    }

    public function update(UpdateDartDTO $userDTO): User
    {
        return (new UpdateDart($userDTO))->handle();
    }
}
