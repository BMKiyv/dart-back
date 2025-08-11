<?php

namespace App\Modules\WebSite\Presenters\Statistics;

use Yaro\Presenter\AbstractPresenter;

final class TourismReportPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'year',
        'quarter',
        'period',
        'from_date',
    ];

    public function getPeriodPresent(): string
    {
        return __("tourism_report.quarter.{$this->model->quarter}") . " {$this->model->year} " . __("tourism_report.year");
    }
}
