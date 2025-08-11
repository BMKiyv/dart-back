<?php

namespace App\Modules\ContentAdministrator\Presenters;

use Yaro\Presenter\AbstractPresenter;
use App\Modules\ContentAdministrator\Models\TourismReport;

final class TourismReportPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'period',
        'attachment',
    ];

    public function getPeriodPresent(): string
    {
        return __("tourism_report.quarter.{$this->model->quarter}") . " {$this->model->year} " . __("tourism_report.year");
    }

    public function getAttachmentPresent()
    {
        return $this->model->getFirstMedia(TourismReport::$nameOfMediaCollectionForTourismReport);
    }
}
