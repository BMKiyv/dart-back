<?php

namespace App\Modules\Core\Spatie\QueryBuilder\Filter;

use Spatie\QueryBuilder\Filters\Filter as SpatieFilter;

/**
 * Abstract Class Filter
 *
 * A filter that will process a request to filter a field in a table.
 *
 * @package App\Modules\Core\Spatie\QueryBuilder\Filter
 */
abstract class Filter implements SpatieFilter
{
   abstract public function getTitle(): string;
}
