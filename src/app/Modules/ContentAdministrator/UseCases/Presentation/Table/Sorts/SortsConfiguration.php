<?php

namespace App\Modules\ContentAdministrator\UseCases\Presentation\Table\Sorts;

use App\Modules\ContentAdministrator\UseCases\Presentation\Table\Sorts\ComplexSorting\AuthorSorting;
use App\Modules\Core\UseCases\Table\Sorts\SortsConfiguration as Configuration;
use Spatie\QueryBuilder\AllowedSort;

final class SortsConfiguration implements Configuration
{
    public function get(): array
    {
        return [
            'title',
            'created_at',
            'updated_at',
           AllowedSort::custom('author', new AuthorSorting)
        ];
    }
}
