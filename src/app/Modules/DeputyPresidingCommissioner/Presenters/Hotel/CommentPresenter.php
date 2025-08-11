<?php

namespace App\Modules\DeputyPresidingCommissioner\Presenters\Hotel;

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

    public function getCreatedAtPresent(): string
    {
        return $this->model->created_at->format('d.m.Y H:i');
    }
}
