<?php

namespace App\Modules\AccessAdministrator\Presenters\Dart;

use App\Modules\Core\Presenter\BasePresenter;

final class ActionForBuildingSelectFilterPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "full_name",
        "position",
        "created_at",
        "working_phone_number",
    ];
}
