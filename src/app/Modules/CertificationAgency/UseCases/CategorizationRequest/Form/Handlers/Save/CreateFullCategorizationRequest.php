<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\CertificationAgency\DTO\CategorizationRequest\SaveHotelCategorizationRequestDTO;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\SaveCriteria;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\GetCategorizationApplication;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\DefineNameOfApplicationModel;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\Checking\CheckIfAllCriteriaAreFilled;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\Checking\CheckCategorizationCriterias;

final class CreateFullCategorizationRequest implements CaseHandler
{
    private SaveHotelCategorizationRequestDTO $categorizationRequestDTO;

    public function __construct(SaveHotelCategorizationRequestDTO $categorizationRequestDTO)
    {
        $this->categorizationRequestDTO = $categorizationRequestDTO;
    }

    public function handle(): CategorizationApplication
    {
        $this->checkRequest();

        DB::transaction(function () {
            $this->createCategorizationApplication();

            (new SaveCriteria($this->categorizationRequestDTO))->handle();
        });

        return (new GetCategorizationApplication($this->categorizationRequestDTO->categorizationApplication->uuid))->handle();
    }

    private function createCategorizationApplication(): void
    {
        $categorizationApplication = CategorizationApplication::where([
            'user_uuid' => $this->categorizationRequestDTO->hotel_uuid,
            'certification_agency_uuid' => Auth::id(),
        ])->first();

        if($categorizationApplication) {
            $categorizationApplication->update([
                'submitted_at' => now(),
                'filing_status' => CategorizationApplication::FILING_STATUS_THE_SUBMITTED,
                'review_status' => CategorizationApplication::REVIEW_STATUS_THE_PENDING_REVIEW,
            ]);

            $this->categorizationRequestDTO->categorizationApplication = $categorizationApplication;
        } else {
            $this->categorizationRequestDTO->categorizationApplication = CategorizationApplication::create([
                'user_uuid' => $this->categorizationRequestDTO->hotel_uuid,
                'certification_agency_uuid' => Auth::id(),
                'submitted_at' => now(),
                'filing_status' => CategorizationApplication::FILING_STATUS_THE_SUBMITTED,
                'review_status' => CategorizationApplication::REVIEW_STATUS_THE_PENDING_REVIEW,
                'categorization_name' => (new DefineNameOfApplicationModel($this->categorizationRequestDTO))->handle(),
                'is_signed' => true,
            ]);
        }
    }

    private function checkRequest(): void
    {
        (new CheckIfAllCriteriaAreFilled($this->categorizationRequestDTO))->handle();

        $this->categorizationRequestDTO = (new CheckCategorizationCriterias($this->categorizationRequestDTO))->handle();
    }
}
