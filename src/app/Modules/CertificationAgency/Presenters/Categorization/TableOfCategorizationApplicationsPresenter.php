<?php

namespace App\Modules\CertificationAgency\Presenters\Categorization;

use App\Modules\Core\Presenter\BasePresenter;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class TableOfCategorizationApplicationsPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "categorization_name",
        "name_of_legal_entity",
        "number",
        "submitted_at",
        "archive",
        "filing_status",
        "review_status",
    ];

    public function getArchivePresent()
    {
        return $this->model->getFirstMedia(CategorizationApplication::$nameOfMediaCollectionForArchive);
    }

    public function getNameOfLegalEntityPresent()
    {
        return $this->model->hotel()->value('name_of_legal_entity');
    }
}
