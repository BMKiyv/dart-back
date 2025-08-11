<?php

namespace App\Modules\Dart\UseCases\Hotel\CategorizationApplications\Operation\Handlers\EditStatus;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class ReturnToRefinement implements CaseHandler
{
    private string $categorizationApplicationUUID;
    private CategorizationApplication $categorizationApplication;

    public function __construct(string $categorizationApplicationUUID)
    {
        $this->categorizationApplicationUUID = $categorizationApplicationUUID;
    }

    public function handle(): void
    {
        $this->categorizationApplication = CategorizationApplication::find($this->categorizationApplicationUUID);

        $this->categorizationApplication->update([
            'filing_status' => CategorizationApplication::FILING_STATUS_THE_DRAFT,
            'review_status' => CategorizationApplication::REVIEW_STATUS_THE_NEEDS_IMPROVEMENT,
        ]);

        $this->deleteTheArchiveOfTheSubmittedCategorizationApplication();
    }

    private function deleteTheArchiveOfTheSubmittedCategorizationApplication(): void
    {
        $this->categorizationApplication->clearMediaCollection(CategorizationApplication::$nameOfMediaCollectionForPDF);
        $this->categorizationApplication->clearMediaCollection(CategorizationApplication::$nameOfMediaCollectionForArchive);
    }
}
