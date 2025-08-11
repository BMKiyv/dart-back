<?php

namespace App\Modules\TourOperator\UseCases\Report\Comment;

use Illuminate\Database\Eloquent\Collection;
use App\Modules\TourOperator\UseCases\Report\Comment\Handlers\GetComments;

final class CommentService
{
    public function getComments(string $reportUUID): Collection
    {
        return (new GetComments($reportUUID))->handle();
    }
}
