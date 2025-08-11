<?php

namespace App\Modules\Dart\UseCases\Hotel\HistoryVoting\Operation;

use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Dart\UseCases\Hotel\HistoryVoting\Operation\Handlers\GetCategorizationApplication;

final class HistoryVotingService
{
    public function getCategorizationApplication(string $categorizationApplicationUUID): CategorizationApplication
    {
        return (new GetCategorizationApplication($categorizationApplicationUUID))->handle();
    }
}
