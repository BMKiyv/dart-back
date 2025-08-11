<?php

namespace App\Modules\Core\Presenter;

use Illuminate\Container\Container;

final class EloquentPresenter
{
    public static function setPresenter(string $model, string $presenter): void
    {
        Container::getInstance()->alias($presenter, "presenter_$model");
    }

    public static function setPresenters(array ...$bindings): void
    {
        $container = Container::getInstance();

        foreach ($bindings as $binding) {
            $container->alias($binding[1], "presenter_$binding[0]");
        }
    }
}
