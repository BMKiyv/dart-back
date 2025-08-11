<?php

namespace App\Modules\AccessAdministrator\Presenters;

use Yaro\Presenter\AbstractPresenter;

final class AccessAdministratorPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'uuid',
        'full_name',
        'department',
        'position',
        'working_phone_number',
        'working_email',
    ];
}
