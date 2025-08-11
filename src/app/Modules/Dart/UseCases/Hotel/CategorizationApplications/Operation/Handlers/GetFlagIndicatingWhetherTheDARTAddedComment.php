<?php

namespace App\Modules\Dart\UseCases\Hotel\CategorizationApplications\Operation\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

/**
 * For sending application to refinement!
 */
final class GetFlagIndicatingWhetherTheDARTAddedComment implements CaseHandler
{
    private string $categorizationApplicationUUID;

    public function __construct(string $categorizationApplicationUUID)
    {
        $this->categorizationApplicationUUID = $categorizationApplicationUUID;
    }

    public function handle(): bool
    {
        /** @var CategorizationApplication $categorizationApplication */
        $categorizationApplication = CategorizationApplication::find($this->categorizationApplicationUUID);

        $latestDateOfSendingApplicationToReview = $categorizationApplication->history()
            ->latest()
            ->where('new_status', CategorizationApplication::REVIEW_STATUS_THE_PENDING_REVIEW)
            ->value('created_at');

        if(is_null($latestDateOfSendingApplicationToReview)) {
            return false;
        }

        return $categorizationApplication->comments()
            ->where('created_at', '>=', $latestDateOfSendingApplicationToReview)
            ->exists();
    }
}
