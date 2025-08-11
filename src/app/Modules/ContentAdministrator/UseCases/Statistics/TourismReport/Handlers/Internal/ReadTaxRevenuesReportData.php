<?php

namespace App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\Internal;

use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Core\UseCases\CaseHandler;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\UploadedFile;

final class ReadTaxRevenuesReportData implements CaseHandler
{
    private UploadedFile $tourismReport;

    public function __construct(UploadedFile $tourismReport)
    {
        $this->tourismReport = $tourismReport;
    }

    public function handle(): array
    {
        try {
            return Excel::toArray(new TaxRevenuesReportImport, $this->tourismReport)[0];
        } catch (\Exception $exception) {
            (new FormRequest)->throwValidationException(['tourism_report' => 'The report is incorrect!']);
        }
    }
}
