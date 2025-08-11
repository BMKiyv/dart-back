<?php

namespace App\Modules\WebSite\Presenters\ResearchFile;

use Yaro\Presenter\AbstractPresenter;
use App\Modules\ContentAdministrator\Models\ResearchFile;

final class ResearchFilePresenter extends AbstractPresenter
{
    protected $arrayable = [
        'uuid',
        'title',
        'type',
        'attachment',
        'created_at',
    ];

    public function getAttachmentPresent()
    {
        return $this->model->getFirstMedia(ResearchFile::$nameOfMediaCollectionForResearchFile);
    }

    public function getCreatedAtPresent(): string
    {
        return $this->model->created_at->format('Y.m.d');
    }
}
