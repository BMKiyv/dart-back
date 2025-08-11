<?php

namespace App\Modules\AccessAdministrator\DTO\Users\Commissioner;

use Carbon\Carbon;
use App\Modules\Core\DTO\SmartDTO;
use App\Modules\AccessAdministrator\DTO\Users\Base\UpdateUserDTO;

final class UpdateCommissionerDTO extends UpdateUserDTO implements SmartDTO
{
    public string $uuid;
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
    public bool $is_active;
}
