<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Comment\Handlers;

use Carbon\CarbonPeriod;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\Hotel\Models\Categorization\CreatedForm\History;
use App\Modules\Hotel\Models\Categorization\CreatedForm\Comment;
use App\Modules\CertificationAgency\Presenters\Categorization\CommentPresenter;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class GetComments implements CaseHandler
{
    public string $categorizationApplicationUUID;

    public function __construct(string $categorizationApplicationUUID)
    {
        $this->categorizationApplicationUUID = $categorizationApplicationUUID;
    }

    public function handle(): Collection
    {
        $period = $this->prepareTheDateFromWhichToSelectMessages();

        return (new Comment)
            ->setPresenterClass(CommentPresenter::class)
            ->newQuery()
            ->where('categorization_application_uuid', $this->categorizationApplicationUUID)
            ->whereBetween('created_at', [$period->start, $period->end])
            ->orderBy('created_at')
            ->get()
            ->groupBy('criterion_uuid');
    }

    private function prepareTheDateFromWhichToSelectMessages(): CarbonPeriod
    {
         $start = History::query()
             ->where('categorization_application_uuid', $this->categorizationApplicationUUID)
             ->where(function (Builder $builder) {
                 $builder->where('old_status', CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_SUBMISSION);
                 $builder->orWhere('old_status', CategorizationApplication::REVIEW_STATUS_THE_NEEDS_IMPROVEMENT);
             })
             ->orWhere('new_status', CategorizationApplication::REVIEW_STATUS_THE_PENDING_REVIEW)
             ->latest()
             ->value('created_at');

        $end = History::query()
            ->where('categorization_application_uuid', $this->categorizationApplicationUUID)
            ->where('old_status', CategorizationApplication::REVIEW_STATUS_THE_PENDING_REVIEW)
            ->where('new_status', CategorizationApplication::REVIEW_STATUS_THE_NEEDS_IMPROVEMENT)
            ->latest()
            ->value('created_at');

        return CarbonPeriod::between($start, $end);
    }
}
