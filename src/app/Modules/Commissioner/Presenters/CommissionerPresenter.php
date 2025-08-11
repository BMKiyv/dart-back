<?php

namespace App\Modules\Commissioner\Presenters;

use Yaro\Presenter\AbstractPresenter;

final class CommissionerPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'uuid',
        'full_name',
        'identification_number',
        'date_of_birth',
        'term_of_office_start',
        'term_of_office_end',
        'work_place',
        'department',
        'position',
        'working_phone_number',
        'working_email',
        'created_at',
        'updated_at',
    ];
}
