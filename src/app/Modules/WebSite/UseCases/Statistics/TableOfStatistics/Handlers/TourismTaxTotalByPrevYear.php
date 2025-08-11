<?php

namespace App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers;

use Illuminate\Support\Facades\DB;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\ContentAdministrator\Models\TaxRevenuesReportData;

final class TourismTaxTotalByPrevYear implements CaseHandler
{
    public function handle(): object
    {
        $year = null;

        $prevYear = TaxRevenuesReportData::where([
          ['year', '<', date('Y')],
        ])->distinct('year')->orderBy('year', 'DESC')->first();

        if($prevYear) {
            $year = $prevYear->year;
        }

        return (object) [
            'period' => (object) [
                'mounth' => $year ? count(DB::select("SELECT DISTINCT ON (date_of_receipt) date_of_receipt uuid FROM tax_revenues_reports_data WHERE year = {$year};")) : 0,
                'year' => $year,
            ],
            'total_sum' => $year ? (float) TaxRevenuesReportData::where(['year' => $year, ['taxpayer_type_id', '=', null ]])->sum('sum') : 0.00,
        ];
    }
}