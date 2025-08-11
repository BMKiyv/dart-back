<?php

namespace App\Modules\ContentAdministrator\Presenters;

use Yaro\Presenter\AbstractPresenter;

final class TableOfNewsPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'uuid',
        'name',
        'author',
        'tags',
        'created_at',
        'updated_at',
    ];

    public function getAuthorPresent(): string
    {
        return $this->model->author->full_name;
    }
}
