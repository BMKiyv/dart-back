<?php

namespace App\Modules\Dart\UseCases\Hotel\CategorizationApplications\Operation;

use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Dart\UseCases\Hotel\CategorizationApplications\Operation\Handlers\GetCategorizationApplication;
use App\Modules\Dart\UseCases\Hotel\CategorizationApplications\Operation\Handlers\EditStatus\ReturnToRefinement;
use App\Modules\Dart\UseCases\Hotel\CategorizationApplications\Operation\Handlers\EditStatus\TransferToCommission;
use App\Modules\Dart\UseCases\Hotel\CategorizationApplications\Operation\Handlers\GetFlagIndicatingWhetherTheDARTAddedComment;

final class CategorizationApplicationService
{
    public function getCategorizationApplication(string $categorizationApplicationUUID): CategorizationApplication
    {
        return (new GetCategorizationApplication($categorizationApplicationUUID))->handle();
    }

    public function returnToRefinement(string $categorizationApplicationUUID): void
    {
        (new ReturnToRefinement($categorizationApplicationUUID))->handle();
    }

    public function transferToCommission(string $categorizationApplicationUUID): void
    {
        (new TransferToCommission($categorizationApplicationUUID))->handle();
    }

    public function getFlagIndicatingWhetherTheDARTAddedComment(string $categorizationApplicationUUID): bool
    {
        return (new GetFlagIndicatingWhetherTheDARTAddedComment($categorizationApplicationUUID))->handle();
    }
}
