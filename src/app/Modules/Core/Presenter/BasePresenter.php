<?php

namespace App\Modules\Core\Presenter;

use Yaro\Presenter\AbstractPresenter;

abstract class BasePresenter extends AbstractPresenter
{
    public function __construct($model = null)
    {
        parent::__construct($model);

        $this->prepareChildPresenters();
    }

    protected function prepareChildPresenters(): void
    {

    }
}
