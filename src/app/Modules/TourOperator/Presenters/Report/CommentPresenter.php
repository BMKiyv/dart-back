<?php

namespace App\Modules\TourOperator\Presenters\Report;

use App\Modules\Core\Presenter\BasePresenter;

final class CommentPresenter extends BasePresenter
{
    protected $arrayable = [
        "message",
        'created_at',
    ];
}
