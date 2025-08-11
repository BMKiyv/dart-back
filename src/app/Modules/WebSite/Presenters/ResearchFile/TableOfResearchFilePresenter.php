<?php

namespace App\Modules\WebSite\Presenters\ResearchFile;

use Yaro\Presenter\AbstractPresenter;
use App\Modules\ContentAdministrator\Models\ResearchFile;

final class TableOfResearchFilePresenter extends AbstractPresenter
{
    protected $arrayable = [
        'uuid',
        'title',
        'type',
        'attachment',
        'created_at',
        'updated_at',
    ];

    public function getAttachmentPresent()
    {
        return $this->model->getFirstMedia(ResearchFile::$nameOfMediaCollectionForResearchFile);
    }
}
