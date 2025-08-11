<?php

namespace App\Modules\Hotel\Presenters\Categorization;

use App\Modules\Core\Presenter\BasePresenter;

final class CommentPresenter extends BasePresenter
{
    protected $arrayable = [
        "message",
        'created_at',
    ];
}
