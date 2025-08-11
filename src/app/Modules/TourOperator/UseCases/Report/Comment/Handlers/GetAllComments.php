<?php

namespace App\Modules\TourOperator\UseCases\Report\Comment\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\TourOperator\Models\Report\CreatedForm\Comment;
use App\Modules\TourOperator\Presenters\Report\CommentPresenter;

final class GetAllComments implements CaseHandler
{
    public string $reportUUID;

    public function __construct(string $reportUUID)
    {
        $this->reportUUID = $reportUUID;
    }

    public function handle(): Collection
    {
        return (new Comment)
            ->setPresenterClass(CommentPresenter::class)
            ->newQuery()
            ->where('report_uuid', $this->reportUUID)
            ->orderBy('created_at')
            ->get()
            ->groupBy('criterion_uuid');
    }
}

