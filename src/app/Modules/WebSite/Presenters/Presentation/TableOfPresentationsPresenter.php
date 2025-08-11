<?php

namespace App\Modules\WebSite\Presenters\Presentation;

use Yaro\Presenter\AbstractPresenter;
use App\Modules\ContentAdministrator\Models\Presentation;

final class TableOfPresentationsPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'uuid',
        'title',
        'attachment',
        'created_at',
        'updated_at',
    ];

    public function getAttachmentPresent()
    {
        return $this->model->getFirstMedia(Presentation::$nameOfMediaCollectionForPresentation);
    }
}
