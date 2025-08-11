<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save\Internal;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\ApplicationSetting;
use App\Modules\CertificationAgency\DTO\CategorizationRequest\SaveHotelCategorizationRequestDTO;

/**
 * TODO. Build full logic for definition categorization name.
 */
final class DefineNameOfApplicationModel implements CaseHandler
{
    private SaveHotelCategorizationRequestDTO $categorizationRequestDTO;

    public function __construct(SaveHotelCategorizationRequestDTO $categorizationRequestDTO) {
        $this->categorizationRequestDTO = $categorizationRequestDTO;
    }

    public function handle(): string
    {
        return ApplicationSetting::first()->getAttribute('name_of_application');
    }
}
