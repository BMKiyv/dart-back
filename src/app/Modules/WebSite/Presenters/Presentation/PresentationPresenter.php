<?php

namespace App\Modules\WebSite\Presenters\Presentation;

use Yaro\Presenter\AbstractPresenter;
use App\Modules\ContentAdministrator\Models\Presentation;

final class PresentationPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'uuid',
        'title',
        'attachment',
        'created_at',
    ];

    public function getAttachmentPresent()
    {
        return $this->model->getFirstMedia(Presentation::$nameOfMediaCollectionForPresentation);
    }

    public function getCreatedAtPresent(): string
    {
        return $this->model->created_at->format('Y.m.d');
    }
}
