<?php

namespace App\Modules\Dart\UseCases\TourOperator\Report\Comment;

use App\Modules\TourOperator\DTO\Report\CommentDTO;
use App\Modules\TourOperator\Models\Report\CreatedForm\Comment;
use App\Modules\Dart\UseCases\TourOperator\Report\Comment\Handlers\AddComment;

final class CommentService
{
    public function addComment(CommentDTO $commentDTO): Comment
    {
        return (new AddComment($commentDTO))->handle();
    }
}
