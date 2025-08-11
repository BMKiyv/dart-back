<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\CertificationAgency\Presenters\Categorization\StructureForRenderingForm\CategorizationApplicationPresenter;

final class GetCategorizationApplication implements CaseHandler
{
    private string $categorizationApplicationUUID;

    public function __construct(string $categorizationApplicationUUID)
    {
        $this->categorizationApplicationUUID = $categorizationApplicationUUID;
    }

    public function handle(): CategorizationApplication
    {
        return
            (new CategorizationApplication)->setPresenterClass(CategorizationApplicationPresenter::class)
                ->where('uuid', $this->categorizationApplicationUUID)
                ->first();
    }
}
