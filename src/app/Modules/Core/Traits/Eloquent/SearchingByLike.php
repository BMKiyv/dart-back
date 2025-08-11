<?php

namespace App\Modules\Core\Traits\Eloquent;

use Illuminate\Database\Eloquent\Builder;

/**
 * Example:
 *      [
 *        '{column name in your table}',
 *        ...,
 *     ],
 * @property array $fieldsForSearchingAsBasic
 *
 *
 * Example:
 *     '{name of relation}' => [
 *        '{column name in table of relation}',
 *        ...,
 *     ],
 * @property array $fieldsForSearchingByRelation
 */
trait SearchingByLike
{
    /**
     * Simple searching, uses sql construction 'like'.
     *
     * @param Builder $builder
     * @param string $query
     *
     * @return Builder
     */
    public function scopeSimpleSearch(Builder $builder, string $query): Builder
    {
        $builder->where(function (Builder $builder) use ($query) {
            $fieldsForSearchingAsBasic = $this->getFieldsForSearchingAsBasic();
            foreach ($fieldsForSearchingAsBasic as $field) {
                $builder->orWhere($field, 'like',  '%' . $query .'%');
            }
        });

        $method = (empty($this->getFieldsForSearchingAsBasic())) ? 'whereHas' : 'orWhereHas';
        $fieldsForSearchingByRelation = $this->getFieldsForSearchingByRelation();
        foreach ($fieldsForSearchingByRelation as $relationName => $fields) {
            $builder->$method($relationName, function ($builder) use ($fields, $query) {
                foreach ($fields as $iteration => $field) {
                    $method = ($iteration === 0) ? 'where' : 'orWhere';
                    $builder->$method($field, 'like',  '%' . $query .'%');
                }
            });
        }

        return $builder;
    }

    private function getFieldsForSearchingAsBasic(): array
    {
        return $this->fieldsForSearchingAsBasic ?? [];
    }

    private function getFieldsForSearchingByRelation(): array
    {
        return $this->fieldsForSearchingByRelation ?? [];
    }
}
