<?php

namespace App\Modules\Hotel\Models\Categorization;

use Illuminate\Container\Container;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

/**
 * @method showForCreatedApplication()
 * @method static getDeletedAtColumn()
 */
trait ShowForCreatedApplication
{
    public function scopeShowForCreatedApplication(Builder $builder): Builder
    {
        $alias = 'hotel_date_of_created_application';
        $date = Container::getInstance()->getAlias($alias);

        if($date != $alias) {
            $builder->withoutGlobalScope(SoftDeletingScope::class);

            $builder->where(function (Builder $builder) use ($date){
                $builder->whereNull(static::getDeletedAtColumn());
                $builder->orWhere('created_at', '<=', $date);
            });
        }

        return $builder;
    }
}
