<?php

namespace App\Modules\TourOperator\Models\Report;

use Illuminate\Container\Container;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

/**
 * @method showForCreatedReport()
 * @method static getDeletedAtColumn()
 */
trait ShowForCreatedReport
{
    public function scopeShowForCreatedReport(Builder $builder): Builder
    {
        $alias = 'tour_operator_date_of_created_report';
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
