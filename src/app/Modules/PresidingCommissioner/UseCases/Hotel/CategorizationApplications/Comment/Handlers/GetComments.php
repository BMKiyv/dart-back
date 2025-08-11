<?php

namespace App\Modules\PresidingCommissioner\UseCases\Hotel\CategorizationApplications\Comment\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\Hotel\Models\Categorization\CreatedForm\Comment;
use App\Modules\PresidingCommissioner\Presenters\Hotel\CommentPresenter;

final class GetComments implements CaseHandler
{
    public string $categorizationApplicationUUID;

    public function __construct(string $categorizationApplicationUUID)
    {
        $this->categorizationApplicationUUID = $categorizationApplicationUUID;
    }

    public function handle(): Collection
    {
        return (new Comment)
            ->setPresenterClass(CommentPresenter::class)
            ->newQuery()
            ->where('categorization_application_uuid', $this->categorizationApplicationUUID)
            ->orderBy('created_at')
            ->get()
            ->groupBy('criterion_uuid');
    }
}
