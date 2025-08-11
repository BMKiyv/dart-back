<?php

namespace App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\WebSite\DTO\RequestForTaxStatisticsDTO;
use App\Modules\ContentAdministrator\Models\TaxRevenuesReportData;
use App\Modules\WebSite\Presenters\Statistics\TourismTaxEqualTablePresenter;

final class TourismTaxEqualTable implements CaseHandler
{
    private RequestForTaxStatisticsDTO $requestForTaxStatisticsDTO;

    public function __construct(RequestForTaxStatisticsDTO $requestForTaxStatisticsDTO)
    {
        $this->requestForTaxStatisticsDTO = $requestForTaxStatisticsDTO;
    }

    public function handle(): object
    {
        $prevQuarter = $this->getTourismTaxByQuarter($this->requestForTaxStatisticsDTO->quarter, $this->requestForTaxStatisticsDTO->year - 1);
        $currentQuarter = $this->getTourismTaxByQuarter($this->requestForTaxStatisticsDTO->quarter, $this->requestForTaxStatisticsDTO->year);
    
        $currentQuarter->items->each(function($row) use ($prevQuarter) {
    
            $row->total_sum_growth = 0;
    
            if($prevQuarter->items) {
                $prev = null;
    
                foreach($prevQuarter->items as $item) {
                    if($row->state_katottg === $item->state_katottg) {
                        $prev = $item;
    
                        break;
                    }
                }
    
                if($prev) {
                    if($prev->sum != 0) {
                        $row->total_sum_growth = round(($row->sum - $prev->sum) / $prev->sum * 100, 2);
                    }
                }
            }
        });

        $currentQuarter->total_sum_growth = 0;

        if($prevQuarter->sum) {
            $currentQuarter->total_sum_growth = round(($currentQuarter->sum - $prevQuarter->sum) / $prevQuarter->sum * 100, 2);
        }

        $sorted = $currentQuarter->items;

        if(request()->sort) {
          $key = mb_str_split(request()->sort)[0] != '-' ? request()->sort : mb_substr(request()->sort, 1);
          $sorted = mb_str_split(request()->sort)[0] != '-' ? $currentQuarter->items->sortBy($key) : $currentQuarter->items->sortByDesc($key);
        }
    
        return (object) [
            'total_sum' => $currentQuarter->sum,
            'total_sum_growth' => $currentQuarter->total_sum_growth,
            'items' => $sorted->values()->all(),
        ];
    }

    public function getTourismTaxByQuarter($quarter, $year)
    {

        $totalSum = (float) TaxRevenuesReportData::where(['year' => $year, 'quarter' => $quarter, ['taxpayer_type_id', '=', null ]])->sum('sum');

        $taxByStates = (new TaxRevenuesReportData)->setPresenterClass(TourismTaxEqualTablePresenter::class)->where([
            'quarter' => $quarter,
            'year' => $year,
            ['types_tourism_activity_id', '!=', 7],
        ])->with(['state'])->select(['uuid', 'state_katottg'])->distinct('state_katottg')->get();

        $taxByStates->each(function($row) use ($quarter, $year) {
            $row->name = $row->state->name;
            
            $row->sum = TaxRevenuesReportData::where([
                'quarter' => $quarter,
                'year' => $year,
                'types_tourism_activity_id' => 7,
                'state_katottg' => $row->state_katottg,
            ])->sum('sum');
        });

        return (object) [
            'sum' => $totalSum,
            'items' => $taxByStates
        ];
    }
}
