<?php

namespace App\Modules\AccessAdministrator\DTO\Users\DeputyPresidingCommissioner;

use App\Modules\AccessAdministrator\DTO\Users\Base\UpdateUserDTO;

final class UpdateDeputyPresidingCommissionerDTO extends UpdateUserDTO
{
    public string $uuid;
    public string $full_name;
    public string $department;
    public string $position;
    public string $working_email;
    public string $working_phone_number;
    public bool $is_active;
}
