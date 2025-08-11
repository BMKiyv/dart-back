<?php

namespace App\Modules\SecretaryOfTheCommission\UseCases\Hotel\CategorizationApplications\Operation\Handlers;

use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Hotel\UseCases\CategorizationRequest\Form\CategorizationRequestService;

final class SetVotingDate implements CaseHandler
{
    private string $categorizationApplicationUUID;
    private Carbon $votingDate;
    private ?UploadedFile $scheduleAttachment;


    public function __construct(
        string $categorizationApplicationUUID,
        Carbon $votingDate,
        ?UploadedFile $scheduleAttachment
    )
    {
        $this->categorizationApplicationUUID = $categorizationApplicationUUID;
        $this->votingDate = $votingDate;
        $this->scheduleAttachment = $scheduleAttachment;
    }

    public function handle(): CategorizationApplication
    {
        $categorizationApplication = CategorizationApplication::find($this->categorizationApplicationUUID);
        $categorizationApplication->update([
            'voting_at' => $this->votingDate,
            'review_status' => CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_VOTING_DATE_SIGNED,
        ]);

        if(! is_null($this->scheduleAttachment)) {
            (new UploadScheduleAttachment($this->categorizationApplicationUUID, $this->scheduleAttachment))->handle();
        }

        return (new CategorizationRequestService)->getCategorizationApplication($this->categorizationApplicationUUID);
    }
}
