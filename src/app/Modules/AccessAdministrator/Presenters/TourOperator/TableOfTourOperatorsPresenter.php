<?php

namespace App\Modules\AccessAdministrator\Presenters\TourOperator;

use App\Modules\Core\Presenter\BasePresenter;

final class TableOfTourOperatorsPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "type_of_activity",
        "name_of_legal_entity",
        "mail_address",
        "code_main",
        "date_of_state_registration",
    ];
}
