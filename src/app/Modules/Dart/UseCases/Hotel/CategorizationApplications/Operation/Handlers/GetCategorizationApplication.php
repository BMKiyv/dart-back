<?php

namespace App\Modules\Dart\UseCases\Hotel\CategorizationApplications\Operation\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Hotel\UseCases\CategorizationRequest\Form\CategorizationRequestService;

final class GetCategorizationApplication implements CaseHandler
{
    private string $categorizationApplicationUUID;

    public function __construct(string $categorizationApplicationUUID)
    {
        $this->categorizationApplicationUUID = $categorizationApplicationUUID;
    }

    public function handle(): CategorizationApplication
    {
        return (new CategorizationRequestService)->getCategorizationApplication($this->categorizationApplicationUUID);
    }
}
