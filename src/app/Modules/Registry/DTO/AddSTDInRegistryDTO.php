<?php

namespace App\Modules\Registry\DTO;

use App\Modules\Core\DTO\BaseDTO;

final class AddSTDInRegistryDTO extends BaseDTO
{
    public string $uuid;
    public string $type;
}
