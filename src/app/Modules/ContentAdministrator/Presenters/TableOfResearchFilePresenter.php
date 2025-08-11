<?php

namespace App\Modules\ContentAdministrator\Presenters;

use Yaro\Presenter\AbstractPresenter;

final class TableOfResearchFilePresenter extends AbstractPresenter
{
    protected $arrayable = [
        'uuid',
        'title',
        'type',
        'author',
        'created_at',
        'updated_at',
    ];

    public function getAuthorPresent(): string
    {
        return $this->model->author->full_name;
    }
}
