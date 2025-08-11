<?php

namespace App\Modules\SecretaryOfTheCommission\Presenters\Hotel;

use App\Modules\Core\Presenter\BasePresenter;

final class CommentPresenter extends BasePresenter
{
    protected $arrayable = [
        "user",
        "message",
        'created_at',
    ];

    public function getUserPresent(): string
    {
        return $this->model->user->role()->value('full_name');
    }
}
