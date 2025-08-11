<?php

namespace App\Modules\AccessAdministrator\Presenters\PresidingCommissioner;

use App\Modules\Core\Presenter\BasePresenter;

final class TableOfPresidingCommissionersPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "full_name",
        "position",
        "working_phone_number",
        "is_active",
        "created_at",
    ];

    public function getIsActivePresent(): bool
    {
        return $this->model->user->is_active;
    }
}
