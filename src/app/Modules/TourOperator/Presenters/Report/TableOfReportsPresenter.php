<?php

namespace App\Modules\TourOperator\Presenters\Report;

use App\Modules\Core\Presenter\BasePresenter;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;

final class TableOfReportsPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "name",
        "number",
        "signed_at",
        "archive",
        "filing_status",
        "review_status",
    ];

    public function getArchivePresent()
    {
        return $this->model->getFirstMedia(Report::$nameOfMediaCollectionForArchive);
    }
}
