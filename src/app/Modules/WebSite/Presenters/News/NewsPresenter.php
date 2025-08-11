<?php

namespace App\Modules\WebSite\Presenters\News;

use Yaro\Presenter\AbstractPresenter;

final class NewsPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'uuid',
        'file',
        'tags',
        'name',
        'text',
        'main',
        'created_at',
    ];

    public function getFilePresent()
    {
        return $this->model->media->first();
    }

    public function getCreatedAtPresent()
    {
        return $this->model->created_at->format('Y.m.d');
    }
}
