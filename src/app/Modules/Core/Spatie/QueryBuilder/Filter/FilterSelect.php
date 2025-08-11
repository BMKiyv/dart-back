<?php

namespace App\Modules\Core\Spatie\QueryBuilder\Filter;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class FilterSelect extends Filter
{
    private string $relationName;
    private string $columnNameInRelationTable;

    public function __construct(
        string $relationName = null,
        string $columnNameInRelationTable = 'id'
    )
    {
        if ($relationName) {
            $this->relationName = $relationName;
            $this->columnNameInRelationTable = $columnNameInRelationTable;
        }
    }

    /**
     * @param Builder $query
     * @param string|array $value
     * @param string $property
     */
    public function __invoke(Builder $query, $value, string $property): void
    {
        if (isset($this->relationName)) {
            $this->filterByRelation($query, $value);
        } else {
            $this->basicFilter($query, $value, $property);
        }
    }

    /**
     * Select the fields that is in the main table.
     *
     * @param Builder $query
     * @param string|array $value
     * @param string $property
     */
    private function basicFilter(Builder $query, $value, string $property): void
    {
        if (is_array($value)) {
            $query->whereIn($property, $value);
        } else {
            $query->where($property, '=', $value);
        }
    }

    /**
     * Select the fields that is in relation to the main table.
     *
     * @param Builder $query
     * @param string|array $input
     */
    private function filterByRelation(Builder $query, $input): void
    {
        $model = $query->getModel();
        $query->whereHas($this->relationName, function ($query) use ($input, $model) {
            if (is_array($input)) {
                switch (get_class($model->{$this->relationName}())) {
//                    //TODO, use strict checking or not?
//                    case BelongsToMany::class:
//                        foreach ($input as $value) {
//                            $query->where($this->columnNameInRelationTable, '=', $value);
//                        }
//                        break;
                    default:
                        $query->whereIn($this->columnNameInRelationTable, $input);
                }

            } else {
                $query->where($this->columnNameInRelationTable, '=', $input);
            }
        });
    }

    public function getTitle(): string
    {
        return 'select';
    }
}
