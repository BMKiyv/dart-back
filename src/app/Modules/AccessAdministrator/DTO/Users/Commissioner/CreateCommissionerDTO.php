<?php

namespace App\Modules\AccessAdministrator\DTO\Users\Commissioner;

use App\Modules\AccessAdministrator\DTO\Users\Base\CreateUserDTO;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\DTO\SmartDTO;
use Carbon\Carbon;

final class CreateCommissionerDTO extends CreateUserDTO implements SmartDTO
{
    public string $role = User::ROLE_THE_COMMISSIONER;

    public string $full_name;
    public string $identification_number;
    /** @var Carbon */
    public Carbon $date_of_birth;
    /** @var Carbon */
    public Carbon $term_of_office_start;
    /** @var Carbon */
    public Carbon $term_of_office_end;
    public string $work_place;
    public string $department;
    public string $position;
    public string $working_email;
    public string $working_phone_number;
}
