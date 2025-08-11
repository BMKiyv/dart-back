<?php

namespace App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\TaxRevenuesTotal;
use App\Modules\ContentAdministrator\Models\TourismReportData;

final class StatisticTotal implements CaseHandler
{
    public function handle(): object
    {
        $year = date('Y') - 1;

        $taxRevenues = (new TaxRevenuesTotal)->handle($year);
        
        $inboundTourists = TourismReportData::where([
            'year' => $year,
            'type' => 'inbound_tourism',
        ])->sum('number_of_tourists');

        $outboundTourists = TourismReportData::where([
            'year' => $year,
            'type' => 'outbound_tourism',
        ])->sum('number_of_tourists');



        return (object) [
            'year' => $year,
            'tax_revenues' => $taxRevenues,
            'inbound_tourism' => (object) [
                'number_of_tourists' => (int) $inboundTourists,
            ],
            'outbound_tourism' => (object) [
                'number_of_tourists' => (int) $outboundTourists,
            ],
        ];
    }
}
