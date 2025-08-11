<?php

namespace App\Modules\PresidingCommissioner\Presenters\Hotel;

use Illuminate\Support\Facades\Auth;
use App\Modules\Core\Presenter\BasePresenter;
use App\Modules\Hotel\Models\HotelCertificate;
use App\Modules\Core\Presenter\EloquentPresenter;
use App\Modules\Hotel\Presenters\CertificatePresenter;
use App\Modules\Voting\Models\Hotel\ParticipantsOfVoting;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CriterionValue;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Hotel\Presenters\Categorization\StructureForRenderingForm\CriterionValuePresenter;

final class CategorizationApplicationPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "filing_status",
        "review_status",
        "is_signed",
        "is_viewed",
        "applied_at",
        "voting_at",
        "criteria",
        "is_voted",
        "voting",
        "schedule_attachment",
        "certificate",
        "archive",
    ];

    protected function prepareChildPresenters(): void
    {
        EloquentPresenter::setPresenter(HotelCertificate::class, CertificatePresenter::class);
        EloquentPresenter::setPresenter(CriterionValue::class, CriterionValuePresenter::class);
    }

    public function getCriteriasPresent()
    {
        return $this->model->getRelationValue('criterias');
    }

    public function getVotingPresent()
    {
        return $this->model->hasOne(VotingForHotelCategorization::class, 'hotel_categorization_application_uuid')
            ->where('start_date', $this->model->voting_at)
            ->latest()
            ->select(['uuid', 'status', 'start_date'])
            ->first();
    }

    public function getIsVotedPresent(): bool
    {
        $vote = $this->model->hasOne(VotingForHotelCategorization::class, 'hotel_categorization_application_uuid')
            ->where('start_date', $this->model->voting_at)
            ->latest()
            ->first();

        if(is_null($vote)) {
            return false;
        }

        $vote = $vote->participants()
            ->where('user_uuid', Auth::id())
            ->value('vote');

        return $vote !== ParticipantsOfVoting::VOTE_IN_WAITING;
    }

    public function getScheduleAttachmentPresent()
    {
        return $this->model->getMedia(CategorizationApplication::$nameOfMediaCollectionForScheduleAttachment)->toArray();
    }

    public function getArchivePresent()
    {
        return $this->model->getFirstMedia(CategorizationApplication::$nameOfMediaCollectionForArchive);
    }

    public function getCertificatePresent()
    {
        return $this->model->getRelationValue('certificate');
    }
}
