<?php

namespace App\Modules\WebSite\DTO;

use App\Modules\Core\DTO\BaseDTO;

final class RequestForStatisticsDTO extends BaseDTO
{
    public int $year;
    public string $quarter;
    public string $typeOfTourism;

    public array $continents = [];
    public array $countries = [];
}
