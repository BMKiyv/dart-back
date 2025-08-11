<?php

namespace App\Modules\Core\UseCases\Table;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TableService
{
    /**
     * Get all entities given filters for client-side table building.
     */
    public function build(): LengthAwarePaginator;
}
