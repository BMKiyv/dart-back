<?php

namespace App\Modules\ContentAdministrator\DTO;

use App\Modules\Core\DTO\BaseDTO;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;

final class QuarterlyReportDTO extends BaseDTO
{
    public int $year;
    public string $quarter;
    public string $type;
    public UploadedFile $tourismReport;

    public ?Carbon $fromDate = null;
    public ?Carbon $toDate = null;
    public ?array $rawReportData = null;

    public function getUniqueValues(): array
    {
        return [
            'year' => $this->year,
            'quarter' => $this->quarter,
            'type' => $this->type,
            'from_date' => $this->fromDate,
            'to_date' => $this->toDate,
        ];
    }
}
