<?php

namespace App\Modules\WebSite\Presenters\Statistics;

use Yaro\Presenter\AbstractPresenter;

final class TourismTaxEqualTablePresenter extends AbstractPresenter
{
    protected $arrayable = [
        'state_katottg',
        'name',
        'sum',
        'total_sum_growth',
    ];
}
