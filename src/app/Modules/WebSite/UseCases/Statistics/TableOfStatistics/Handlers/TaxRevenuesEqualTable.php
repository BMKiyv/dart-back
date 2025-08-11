<?php

namespace App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\WebSite\DTO\RequestForTaxStatisticsDTO;
use App\Modules\ContentAdministrator\Models\TaxRevenuesReportData;
use App\Modules\WebSite\Presenters\Statistics\TaxRevenuesEqualTablePresenter;

final class TaxRevenuesEqualTable implements CaseHandler
{
    private RequestForTaxStatisticsDTO $requestForTaxStatisticsDTO;

    public function __construct(RequestForTaxStatisticsDTO $requestForTaxStatisticsDTO)
    {
        $this->requestForTaxStatisticsDTO = $requestForTaxStatisticsDTO;
    }
    
    public function handle(): object
    {
        $prevQuarter = $this->getTaxRevenuesByQuarter($this->requestForTaxStatisticsDTO->quarter, $this->requestForTaxStatisticsDTO->year - 1);
        $currentQuarter = $this->getTaxRevenuesByQuarter($this->requestForTaxStatisticsDTO->quarter, $this->requestForTaxStatisticsDTO->year);
    
        $currentQuarter->total_taxpayers_growth = 0;
        $currentQuarter->total_sum_growth = 0;

        $currentQuarter->items->each(function($row) use ($prevQuarter) {
    
            $row->total_taxpayers_growth = 0;
            $row->total_sum_growth = 0;
            $row->percent_growth = 0;
    
            if($prevQuarter->items) {
                $prev = null;
    
                foreach($prevQuarter->items as $item) {
                    if($row->types_tourism_activity_id === $item->types_tourism_activity_id) {
                        $prev = $item;
    
                        break;
                    }
                }
    
                if($prev) {
                    if($prev->total_taxpayers) {
                        $row->total_taxpayers_growth = round(($row->total_taxpayers - $prev->total_taxpayers) / $prev->total_taxpayers * 100, 1);
                    }
    
                    if($prev->sum != 0) {
                        $row->total_sum_growth = round(($row->sum - $prev->sum) / $prev->sum * 100, 1);
                    }
    
                    if($prev->percent != 0) {
                        $row->percent_growth = round(($row->percent - $prev->percent) / $prev->percent * 100, 1);
                    }
                }
            }
        });

        if($prevQuarter->total_taxpayers) {
            $currentQuarter->total_taxpayers_growth = round(($currentQuarter->total_taxpayers - $prevQuarter->total_taxpayers) / $prevQuarter->total_taxpayers * 100, 1);
        }

        if($prevQuarter->total_sum) {
            if($prevQuarter->total_sum != 0) {
                $currentQuarter->total_sum_growth = round(($currentQuarter->total_sum - $prevQuarter->total_sum) / $prevQuarter->total_sum * 100, 1);
            }
        }

        $sorted = $currentQuarter->items;

        if(request()->sort) {
            $key = mb_str_split(request()->sort)[0] != '-' ? request()->sort : mb_substr(request()->sort, 1);
            $sorted = mb_str_split(request()->sort)[0] != '-' ? $currentQuarter->items->sortBy($key) : $currentQuarter->items->sortByDesc($key);
        }
    
        return (object) [
            'total_taxpayers' => $currentQuarter->total_taxpayers,
            'total_taxpayers_growth' => $currentQuarter->total_taxpayers_growth,
            'total_sum' => $currentQuarter->total_sum,
            'total_sum_growth' => $currentQuarter->total_sum_growth,
            'items' => $sorted->values()->all(),
        ];
    }

    public function getTaxRevenuesByQuarter($quarter, $year): object
    {
        $totalSum = (float) TaxRevenuesReportData::where(['year' => $year, 'quarter' => $quarter, ['taxpayer_type_id', '!=', null ]])->sum('sum');
        $totalTaxpayersPaid = (int) TaxRevenuesReportData::where(['year' => $year, 'quarter' => $quarter, ['taxpayer_type_id', '!=', null ]])->sum('taxpayers_paid_count');

        $model = (new TaxRevenuesReportData)->setPresenterClass(TaxRevenuesEqualTablePresenter::class);

        $typesTourismActivity = $model->where([
            'quarter' => $quarter,
            'year' => $year,
            ['types_tourism_activity_id', '!=', 7],
        ])->with(['typesTourismActivity'])->select(['uuid', 'types_tourism_activity_id'])->distinct('types_tourism_activity_id')->get();

        $typesTourismActivity->each(function($row) use ($quarter, $year, $totalSum) {
            $row->name = $row->typesTourismActivity->name;
            
            $row->sum = TaxRevenuesReportData::where([
                'quarter' => $quarter,
                'year' => $year,
                'types_tourism_activity_id' => $row->typesTourismActivity->id,
                ['taxpayer_type_id', '!=', null ]
            ])->sum('sum');

            $row->total_taxpayers = (int) TaxRevenuesReportData::where([
                'quarter' => $quarter,
                'year' => $year,
                'types_tourism_activity_id' => $row->typesTourismActivity->id,
                ['taxpayer_type_id', '!=', null ]
            ])->sum('taxpayers_paid_count');

            $row->percent = (float) bcdiv( ($row->sum / $totalSum) * 100, 1, 1);
        });

        return (object) [
            'total_taxpayers' => $totalTaxpayersPaid,
            'total_sum' => $totalSum,
            'items' => $typesTourismActivity,
        ];
    }
}
