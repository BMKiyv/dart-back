<?php

namespace App\Modules\Core\Traits\Eloquent;

use Yaro\Presenter\PresenterTrait;
use Illuminate\Container\Container;
use Illuminate\Database\Eloquent\Model;

trait Presenter
{
    use PresenterTrait;

    public bool $usePresenter = true;

    public function disablePresenter(): self
    {
        $this->presenter = false;

        return $this;
    }

    final public function toArray(): array
    {
        $this->loadDataFromContainer();

        if($this->usePresenter) {
            $presenter = $this->getPresenterClass();
            if ($presenter) {
                $presenter = new $presenter($this);

                return $presenter->toArray();
            }
        }

        return array_merge($this->attributesToArray(), $this->relationsToArray());
    }

    public function setPresenterClass(string $class): self
    {
        $this->presenter = $class;
        $this->usePresenter = true;

        return $this;
    }

    public function loadDataFromContainer(): void
    {
        $alias = 'presenter_'.get_class($this);

        $presenterFromContainer = Container::getInstance()->getAlias($alias);
        if($presenterFromContainer !== $alias) {
            $this->presenter = $presenterFromContainer;
            $this->usePresenter = true;
        }
    }

    /**
     * Create a new instance of the given model.
     *
     * @param  array  $attributes
     * @param  bool  $exists
     *
     * @return Model
     */
    public function newInstance($attributes = [], $exists = false): Model
    {
        $model = parent::newInstance($attributes, $exists);

        if(isset($this->presenter)) {
            $model->presenter = $this->presenter;
        }

        if(isset($this->usePresenter)) {
            $model->usePresenter = $this->usePresenter;
        }

        return $model;
    }
}
