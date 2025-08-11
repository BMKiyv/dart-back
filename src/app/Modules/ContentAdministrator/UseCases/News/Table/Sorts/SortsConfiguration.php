<?php

namespace App\Modules\ContentAdministrator\UseCases\News\Table\Sorts;

use App\Modules\ContentAdministrator\UseCases\News\Table\Sorts\ComplexSorting\AuthorSorting;
use App\Modules\Core\UseCases\Table\Sorts\SortsConfiguration as Configuration;
use Spatie\QueryBuilder\AllowedSort;

final class SortsConfiguration implements Configuration
{
    public function get(): array
    {
        return [
            'name',
            'created_at',
            'updated_at',
           AllowedSort::custom('author', new AuthorSorting)
        ];
    }
}
