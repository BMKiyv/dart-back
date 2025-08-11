<?php

namespace App\Modules\DeputyPresidingCommissioner\UseCases\Hotel\CategorizationApplications\Operation;

use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\DeputyPresidingCommissioner\UseCases\Hotel\CategorizationApplications\Operation\Handlers\GetCategorizationApplication;

final class CategorizationApplicationService
{
    public function getCategorizationApplication(string $categorizationApplicationUUID): CategorizationApplication
    {
        return (new GetCategorizationApplication($categorizationApplicationUUID))->handle();
    }
}
