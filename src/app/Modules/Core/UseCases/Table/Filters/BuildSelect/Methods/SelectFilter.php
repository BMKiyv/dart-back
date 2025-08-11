<?php

namespace App\Modules\Core\UseCases\Table\Filters\BuildSelect\Methods;

interface SelectFilter {
    /***
     * Sends a prepared structure for building a client-side select filter.
     *
     * Example:
     *  select:
     *   option:
     *    {name} => {value}
     *
     * @return array
     */
    public function getPrepareData(): array;
}
