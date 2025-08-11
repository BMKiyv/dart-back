<?php

namespace App\Modules\Hotel\UseCases\CategorizationRequest\Comment;

use Illuminate\Database\Eloquent\Collection;
use App\Modules\Hotel\UseCases\CategorizationRequest\Comment\Handlers\GetComments;

final class CommentService
{
    public function getComments(string $categorizationApplicationUUID): Collection
    {
        return (new GetComments($categorizationApplicationUUID))->handle();
    }
}
