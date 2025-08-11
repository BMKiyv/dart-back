<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\ArchiveGeneration;

use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\ArchiveGeneration\Handlers\BuildPDF;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\ArchiveGeneration\Handlers\BuildArchive;

final class RunArchiveGeneration
{
    private CategorizationApplication $categorizationApplication;

    public function __construct(CategorizationApplication $categorizationApplication)
    {
        $this->categorizationApplication = $categorizationApplication;
    }

    public function handle(): void
    {
        (new BuildPDF($this->categorizationApplication))->handle();

        (new BuildArchive($this->categorizationApplication))->handle();
    }
}
