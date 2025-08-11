<?php

namespace App\Modules\Core\Presenter;

use Yaro\Presenter\AbstractPresenter;

final class EventLogPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'user_uuid',
        'username',
        'action',
        'ip',
        'date_time',
    ];
}
