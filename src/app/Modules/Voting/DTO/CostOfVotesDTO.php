<?php

namespace App\Modules\Voting\DTO;

use App\Modules\Core\DTO\BaseDTO;

final class CostOfVotesDTO extends BaseDTO
{
    public float $upgrade;
    public float $downgrade;
    public float $declined;
    public float $revision;
}
