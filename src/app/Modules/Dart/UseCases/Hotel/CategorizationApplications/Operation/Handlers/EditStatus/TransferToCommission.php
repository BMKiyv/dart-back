<?php

namespace App\Modules\Dart\UseCases\Hotel\CategorizationApplications\Operation\Handlers\EditStatus;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Dart\Jobs\Notify\NotifyCommissionOfANewCategorizationApplication;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class TransferToCommission implements CaseHandler
{
    private string $categorizationApplicationUUID;

    public function __construct(string $categorizationApplicationUUID)
    {
        $this->categorizationApplicationUUID = $categorizationApplicationUUID;
    }

    public function handle(): void
    {
        $categorizationApplication = CategorizationApplication::find($this->categorizationApplicationUUID);

        $categorizationApplication->update([
            'review_status' => CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_VOTING_DATE,
        ]);

        NotifyCommissionOfANewCategorizationApplication::dispatch($categorizationApplication);
    }
}
