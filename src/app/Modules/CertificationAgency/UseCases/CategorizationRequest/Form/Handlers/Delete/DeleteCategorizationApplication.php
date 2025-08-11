<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Delete;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class DeleteCategorizationApplication implements CaseHandler
{
    private string $categorizationApplicationUUID;
    private CategorizationApplication $categorizationApplication;

    public function __construct(string $categorizationApplicationUUID)
    {
        $this->categorizationApplicationUUID = $categorizationApplicationUUID;
    }

    public function handle(): void
    {
        $this->categorizationApplication = CategorizationApplication::query()
            ->where('uuid', $this->categorizationApplicationUUID)
            ->first();

        $this->deleteCriterias();

        $this->categorizationApplication->delete();
    }

    private function deleteCriterias(): void
    {
        $criterias = $this->categorizationApplication->criteria();

        foreach ($criterias->cursor() as $criterion) {
            $criterion->delete();
        }
    }
}
