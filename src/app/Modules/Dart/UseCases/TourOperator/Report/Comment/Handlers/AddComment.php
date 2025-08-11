<?php

namespace App\Modules\Dart\UseCases\TourOperator\Report\Comment\Handlers;

use Illuminate\Support\Facades\Auth;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\DTO\Report\CommentDTO;
use App\Modules\TourOperator\Models\Report\CreatedForm\Comment;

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
