<?php

namespace App\Modules\TourOperator\DTO\Report;

use App\Modules\Core\DTO\BaseDTO;
use App\Modules\Core\DTO\SmartDTO;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;

class SaveReportDTO extends BaseDTO implements SmartDTO
{
    public ?Report $report = null;

    /**
     * @var \App\Modules\TourOperator\DTO\Report\Child\CriterionDTO[]
     */
    public array $criterias = [];
}
