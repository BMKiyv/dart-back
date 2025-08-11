<?php

namespace App\Modules\Core\Traits\Eloquent;

/**
 * Holds the methods' names of Eloquent Relations
 * to fall on delete cascade or on restoring.
 *
 * @property array $relationsToCascade
 */
trait SoftDeleteRelationships
{
    /**
     * @return array
     */
    public static function getRelationsToCascade(): array
    {
        return self::$relationsToCascade;
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function($resource) {
            foreach (static::getRelationsToCascade() as $relation) {
                foreach ($resource->{$relation}()->get() as $model) {
                    $model->delete();
                }
            }
        });

        static::restoring(function($resource) {
            foreach (static::getRelationsToCascade() as $relation) {
                foreach ($resource->{$relation}()->withTrashed()->get() as $model) {
                    $model->withTrashed()->restore();
                }
            }
        });
    }
}
