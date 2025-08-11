<?php

namespace App\Modules\Hotel\Jobs;

use App\Modules\Core\Jobs\BaseJob;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Hotel\UseCases\CategorizationRequest\Form\Handlers\ArchiveGeneration\RunArchiveGeneration;

final class CreateAnArchiveOfTheSubmittedCategorizationApplicationJob extends BaseJob
{
    private CategorizationApplication $categorizationApplication;

    public function __construct(CategorizationApplication $categorizationApplication)
    {
        $this->categorizationApplication = $categorizationApplication;
    }

    public function handle(): void
    {
        (new RunArchiveGeneration($this->categorizationApplication))->handle();
    }
}
