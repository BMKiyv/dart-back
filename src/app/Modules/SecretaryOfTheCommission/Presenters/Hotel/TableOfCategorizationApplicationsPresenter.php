<?php

namespace App\Modules\SecretaryOfTheCommission\Presenters\Hotel;

use App\Modules\Core\Presenter\BasePresenter;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class TableOfCategorizationApplicationsPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "name_of_legal_entity",
        "categorization_name",
        "number",
        "submitted_at",
        "voting_at",
        "archive",
        "filing_status",
        "review_status",
    ];

    public function getNameOfLegalEntityPresent()
    {
        return $this->model->hotel()->value('name_of_legal_entity');
    }

    public function getArchivePresent()
    {
        return $this->model->getFirstMedia(CategorizationApplication::$nameOfMediaCollectionForArchive);
    }
}
