<?php

namespace App\Modules\TourOperator\UseCases\Report\Comment\Handlers;

use Carbon\CarbonPeriod;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\TourOperator\Models\Report\CreatedForm\History;
use App\Modules\TourOperator\Models\Report\CreatedForm\Comment;
use App\Modules\TourOperator\Presenters\Report\CommentPresenter;

final class GetCommentsForRoleTheTourOperator implements CaseHandler
{
    public string $reportUUID;

    public function __construct(string $reportUUID)
    {
        $this->reportUUID = $reportUUID;
    }

    public function handle(): Collection
    {
        if ($this->checkIfThereAreComments()) {
            return new Collection();
        }

        $period = $this->prepareTheDateFromWhichToSelectMessages();

        return (new Comment)
            ->setPresenterClass(CommentPresenter::class)
            ->newQuery()
            ->where('report_uuid', $this->reportUUID)
            ->whereBetween('created_at', [$period->start, $period->end])
            ->orderBy('created_at')
            ->get()
            ->groupBy('criterion_uuid');
    }

    private function checkIfThereAreComments(): bool
    {
        $reviewStatus = Report::where('uuid', $this->reportUUID)->value('review_status');

        return $reviewStatus !== Report::REVIEW_STATUS_THE_NEEDS_IMPROVEMENT;
    }

    private function prepareTheDateFromWhichToSelectMessages(): CarbonPeriod
    {
        $start = History::query()
            ->where('report_uuid', $this->reportUUID)
            ->where(function (Builder $builder) {
                $builder->where('old_status', Report::REVIEW_STATUS_THE_WAITING_FOR_SUBMISSION);
                $builder->orWhere('old_status', Report::REVIEW_STATUS_THE_NEEDS_IMPROVEMENT);
            })
            ->where('new_status', Report::REVIEW_STATUS_THE_PENDING_REVIEW)
            ->latest()
            ->value('created_at');

        $end = History::query()
            ->where('report_uuid', $this->reportUUID)
            ->where('old_status', Report::REVIEW_STATUS_THE_PENDING_REVIEW)
            ->where('new_status', Report::REVIEW_STATUS_THE_NEEDS_IMPROVEMENT)
            ->latest()
            ->value('created_at');

        return CarbonPeriod::between($start, $end);
    }
}

