<?php

namespace App\Modules\WebSite\Presenters\News;

use Yaro\Presenter\AbstractPresenter;

final class NewsMinPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'uuid',
        'file',
        'name',
        'tags',
        'text',
        'main',
        'created_at',
    ];

    public function getFilePresent()
    {
        return $this->model->media->first()->getFullUrl();
    }

    public function getCreatedAtPresent()
    {
        return $this->model->created_at->format('Y.m.d');
    }
}
