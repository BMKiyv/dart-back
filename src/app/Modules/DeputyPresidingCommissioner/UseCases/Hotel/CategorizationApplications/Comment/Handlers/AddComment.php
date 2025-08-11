<?php

namespace App\Modules\DeputyPresidingCommissioner\UseCases\Hotel\CategorizationApplications\Comment\Handlers;

use Illuminate\Support\Facades\Auth;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\DTO\CategorizationRequest\CommentDTO;
use App\Modules\Hotel\Models\Categorization\CreatedForm\Comment;

final class AddComment implements CaseHandler
{
    private CommentDTO $commentDTO;

    public function __construct(CommentDTO $commentDTO)
    {
        $this->commentDTO = $commentDTO;
    }

    public function handle(): Comment
    {
        $this->commentDTO->user_uuid = Auth::id();

        return Comment::create($this->commentDTO->toArray());
    }
}
