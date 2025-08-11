<?php

namespace App\Modules\TourOperator\DTO\Report;

use Ramsey\Uuid\Uuid;

final class EditReportDTO extends SaveReportDTO
{
    public string $reportUuid;

    /**
     * @param uuid[]
     */
    public array $deleteCriterias = [];

    /**
     * @param uuid[]
     */
    public array $deleteAttachments = [];
}
