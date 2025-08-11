<?php

namespace App\Modules\AccessAdministrator\Presenters\Dart;

use App\Modules\Core\Presenter\BasePresenter;

final class TableOfDartsPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "full_name",
        "position",
        "created_at",
        "working_phone_number",
        "is_active",
    ];

    public function getIsActivePresent(): bool
    {
        return $this->model->user->is_active;
    }
}
