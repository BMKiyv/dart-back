<?php

namespace App\Modules\Dart\Presenters;

use Yaro\Presenter\AbstractPresenter;

final class DartPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'uuid',
        'full_name',
        'department',
        'position',
        'working_phone_number',
        'working_email',
        'created_at',
        'updated_at',
    ];
}
