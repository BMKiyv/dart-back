<?php

namespace App\Modules\WebSite\Presenters\Statistics;

use Yaro\Presenter\AbstractPresenter;

final class TaxRevenuesEqualTablePresenter extends AbstractPresenter
{
    protected $arrayable = [
        'types_tourism_activity_id',
        'name',
        'sum',
        'total_taxpayers',
        'total_taxpayers_growth',
        'percent',
        'total_taxpayers_growth',
        'total_sum_growth',
        'percent_growth',
        'total_sum',
        'total_sum_growth',
    ];
}
