<?php

namespace App\Modules\DeputyPresidingCommissioner\UseCases\Hotel\CategorizationApplications\Comment;

use Illuminate\Database\Eloquent\Collection;
use App\Modules\Hotel\DTO\CategorizationRequest\CommentDTO;
use App\Modules\Hotel\Models\Categorization\CreatedForm\Comment;
use App\Modules\DeputyPresidingCommissioner\UseCases\Hotel\CategorizationApplications\Comment\Handlers\AddComment;
use App\Modules\DeputyPresidingCommissioner\UseCases\Hotel\CategorizationApplications\Comment\Handlers\GetComments;

final class CommentService
{
    public function addComment(CommentDTO $commentDTO): Comment
    {
        return (new AddComment($commentDTO))->handle();
    }

    public function getComments(string $categorizationApplicationUUID): Collection
    {
        return (new GetComments($categorizationApplicationUUID))->handle();
    }
}
