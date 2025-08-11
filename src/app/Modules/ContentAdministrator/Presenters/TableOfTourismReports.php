<?php

namespace App\Modules\ContentAdministrator\Presenters;

use Yaro\Presenter\AbstractPresenter;

final class TableOfTourismReports extends AbstractPresenter
{
    protected $arrayable = [
        "uuid",
        "type",
        "type_en",
        "period",
        "from_date",
        "year",
        "quarter",
        "created_at",
        "updated_at",
    ];

    public function getTypePresent(): string
    {
        return __("tourism_report.type.{$this->model->type}");
    }

    public function getTypeEnPresent(): string
    {
        return $this->model->type;
    }

    public function getPeriodPresent(): string
    {
        return __("tourism_report.quarter.{$this->model->quarter}") . " {$this->model->year} " . __("tourism_report.year");
    }
}
