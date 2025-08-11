<?php

namespace App\Modules\CertificationAgency\Presenters;

use Yaro\Presenter\AbstractPresenter;

final class CertificationAgencyPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'uuid',
        'full_name',
        'edrpou',
        'phone',
        'working_email',
        'created_at',
        'updated_at',
    ];
}
