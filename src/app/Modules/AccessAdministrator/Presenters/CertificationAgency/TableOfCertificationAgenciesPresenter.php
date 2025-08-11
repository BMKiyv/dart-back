<?php

namespace App\Modules\AccessAdministrator\Presenters\CertificationAgency;

use App\Modules\Core\Presenter\BasePresenter;

final class TableOfCertificationAgenciesPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "full_name",
        "email",
        "edrpou",
        "phone",
        "working_email",
        "is_active",
        "created_at",
    ];

    public function getIsActivePresent(): bool
    {
        return $this->model->user->is_active;
    }
}
