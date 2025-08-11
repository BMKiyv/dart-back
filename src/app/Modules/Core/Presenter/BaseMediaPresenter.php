<?php

namespace App\Modules\Core\Presenter;

use App\Modules\Core\Models\Media;
use Yaro\Presenter\AbstractPresenter;

final class BaseMediaPresenter extends AbstractPresenter
{
    /**
     * @var $model Media
     */
    protected $model;

    protected $arrayable = [
        'id',
        'original_url',
        'file_name',
        'size',
        'mime',
    ];

    public function getOriginalUrlPresent()
    {
        return $this->model->getFullUrl();
    }

    public function getFileNamePresent()
    {
        return $this->model->file_name;
    }

    public function getSizePresent()
    {
        return $this->model->size;
    }

    public function getMimePresent()
    {
        return $this->model->mime_type;
    }
}
