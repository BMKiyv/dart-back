<?php

namespace App\Modules\PresidingCommissioner\UseCases\Hotel\CategorizationApplications\Operation\Handlers;

use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Hotel\UseCases\CategorizationRequest\Form\CategorizationRequestService;
use App\Modules\SecretaryOfTheCommission\UseCases\Hotel\CategorizationApplications\Operation\Handlers\UploadScheduleAttachment;

final class SetVotingDate implements CaseHandler
{
    private Carbon $votingDate;
    private ?UploadedFile $scheduleAttachment;
    private string $categorizationApplicationUUID;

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
        ]);

        if(! is_null($this->scheduleAttachment)) {
            (new UploadScheduleAttachment($this->categorizationApplicationUUID, $this->scheduleAttachment))->handle();
        }

        return (new CategorizationRequestService)->getCategorizationApplication($this->categorizationApplicationUUID);
    }
}

