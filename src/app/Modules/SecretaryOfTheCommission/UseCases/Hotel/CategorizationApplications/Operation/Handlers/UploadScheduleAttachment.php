<?php

namespace App\Modules\SecretaryOfTheCommission\UseCases\Hotel\CategorizationApplications\Operation\Handlers;

use Illuminate\Http\UploadedFile;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class UploadScheduleAttachment implements CaseHandler
{
    private string $categorizationApplicationUUID;
    private UploadedFile $scheduleAttachment;

    public function __construct(
        string $categorizationApplicationUUID,
        UploadedFile $scheduleAttachment
    )
    {
        $this->categorizationApplicationUUID = $categorizationApplicationUUID;
        $this->scheduleAttachment = $scheduleAttachment;
    }

    public function handle(): void
    {
        /** @var CategorizationApplication $categorizationApplication */
        $categorizationApplication = CategorizationApplication::find($this->categorizationApplicationUUID);

        $categorizationApplication->clearMediaCollection(CategorizationApplication::$nameOfMediaCollectionForScheduleAttachment);
        $categorizationApplication->addMedia($this->scheduleAttachment)->toMediaCollection(CategorizationApplication::$nameOfMediaCollectionForScheduleAttachment);
    }
}
