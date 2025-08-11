<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\ArchiveGeneration\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

//TODO
final class GetTemporaryPath implements CaseHandler
{
    private CategorizationApplication $categorizationApplication;

    public function __construct(CategorizationApplication $categorizationApplication)
    {
        $this->categorizationApplication = $categorizationApplication;
    }

    public function handle(): string
    {
        return sys_get_temp_dir() . '/' . uniqid($this->categorizationApplication->getKey() . '.') . '.hotel_categorization_application';
    }
}
