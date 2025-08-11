<?php

namespace App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters\TourOperator;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Exceptions\InvalidFilterValue;
use App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters\BaseFilter;

final class FilterState extends BaseFilter
{

    private $capitalId = 31647;

    /**
     * @param  Builder   $query
     * @param  integer[] $range
     * @param  string    $property
     *
     * @throws InvalidFilterValue
     */
    public function __invoke(Builder $query, $inputData, string $property)
    {
        if(is_array($inputData)) {
            if(in_array('27', $inputData)) {
                $ids = [];

                foreach($inputData as $id) {
                    if($id != 27) {
                        $ids[] = $id;
                    }
                }

                $query->whereIn('state_id', $ids);
                $query->orWhere('settlement_id', $this->capitalId);
            } else {
                $query->whereIn('state_id', $inputData);
            }
        } else {
            if($inputData == 27) {
                $query->where('settlement_id', $this->capitalId);
            } else {
                $query->where('state_id', $inputData);
            }
        }
    }

    public function getTitle(): string
    {
        return 'location_state';
    }
}
