<?php

namespace App\Modules\Dart\Presenters\Hotel;

use App\Modules\Core\Presenter\BasePresenter;

final class TableOfCategorizationApplicationsPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "name_of_legal_entity",
        "categorization_name",
        "number",
        "submitted_at",
        "voting_at",
        "filing_status",
        "filing_status",
        "review_status",
    ];

    public function getNameOfLegalEntityPresent()
    {
        return $this->model->hotel()->value('name_of_legal_entity');
    }

}
