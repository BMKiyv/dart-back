<?php

namespace App\Modules\AccessAdministrator\DTO\Users\Base;

use App\Modules\Core\DTO\DTO;
use App\Modules\Core\DTO\BaseDTO;

class CreateUserDTO extends BaseDTO
{
    public string $role_uuid = '';
    public string $role;

    public string $email;
    public string $password;

    public bool $is_active = true;

    public function getUserDTO(): CreateUserDTO
    {
        return CreateUserDTO::fromArray([
            'role' => $this->role,
            'email' => $this->email,
            'password' => $this->password,
        ]);
    }
}
