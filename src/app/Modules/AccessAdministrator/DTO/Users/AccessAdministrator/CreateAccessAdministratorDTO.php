<?php

namespace App\Modules\AccessAdministrator\DTO\Users\AccessAdministrator;

use App\Modules\AccessAdministrator\DTO\Users\Base\CreateUserDTO;
use App\Modules\Authorization\Models\User;

final class CreateAccessAdministratorDTO extends CreateUserDTO
{
    public string $role = User::ROLE_THE_ACCESS_ADMINISTRATOR;

    public string $full_name;
    public string $department;
    public string $position;
    public string $working_email;
    public string $working_phone_number;
}
