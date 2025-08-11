<?php

namespace App\Modules\AccessAdministrator\UseCases\BaseHandlers;

use App\Modules\AccessAdministrator\Notifications\UserRegistration;
use Illuminate\Support\Facades\Hash;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Authorization\Models\RoleOfUser;
use App\Modules\AccessAdministrator\DTO\Users\Base\CreateUserDTO;

abstract class BaseCreateUser implements CaseHandler
{
    /**
     * Create model the user for model the role.
     *
     * @param CreateUserDTO $userDTO
     * @param RoleOfUser $role
     *
     * @return User
     */
    protected function createUserModel(CreateUserDTO $userDTO, RoleOfUser $role): User
    {
        $openPassword = $userDTO->password;
        $userDTO->password = Hash::make($userDTO->password, ['bcrypt']);
        $userDTO->role_uuid = $role->uuid;

        $user = User::create($userDTO->toArray());

        $user->role()->save($role);

        $user->notify(new UserRegistration($user, $openPassword));

        $user->refresh();

        return $user;
    }
}
