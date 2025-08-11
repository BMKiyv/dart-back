<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Edit;

use Illuminate\Support\Facades\DB;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\CertificationAgency\DTO\CategorizationRequest\EditHotelCategorizationRequestDTO;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\GetCategorizationApplication;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\Checking\CheckCategorizationCriterias;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\SaveCriteria as CreateOrUpdateCriteria;

final class EditCategorizationRequest implements CaseHandler
{
    private EditHotelCategorizationRequestDTO $categorizationRequestDTO;

    public function __construct(EditHotelCategorizationRequestDTO $categorizationRequestDTO)
    {
        $this->categorizationRequestDTO = $categorizationRequestDTO;
    }

    public function handle(): CategorizationApplication
    {
        $this->categorizationRequestDTO->categorizationApplication = CategorizationApplication::find($this->categorizationRequestDTO->categorizationApplicationUuid);

        $this->checkRequest();

        DB::transaction(function () {
            (new DeleteAttachments($this->categorizationRequestDTO))->handle();
            (new DeleteCriteria($this->categorizationRequestDTO))->handle();
            (new CreateOrUpdateCriteria($this->categorizationRequestDTO))->handle();
        });

        return (new GetCategorizationApplication($this->categorizationRequestDTO->categorizationApplicationUuid))->handle();
    }

    private function checkRequest(): void
    {
        $this->categorizationRequestDTO = (new CheckCategorizationCriterias($this->categorizationRequestDTO))->handle();
    }
}
