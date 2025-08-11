<?php

namespace App\Modules\AccessAdministrator\Presenters\Hotel;

use App\Modules\Core\Presenter\BasePresenter;

final class TableOfHotelsPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "title",
        "code_main",
        "settlement",
        "name_of_legal_entity",
        "mail_address",
        "date_of_state_registration",
        "notes",
    ];

//    public function getSettlementPresent() {
//        return $this->model->getRelationValue('settlement')->public_name;
//    }
}
