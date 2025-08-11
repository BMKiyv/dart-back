<?php

namespace App\Modules\WebSite\DTO;

use App\Modules\Core\DTO\BaseDTO;

final class RequestForTaxStatisticsDTO extends BaseDTO
{
    public int $year;
    public string $quarter;
}
