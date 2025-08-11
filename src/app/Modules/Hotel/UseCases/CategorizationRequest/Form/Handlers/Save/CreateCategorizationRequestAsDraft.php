<?php

namespace App\Modules\Hotel\UseCases\CategorizationRequest\Form\Handlers\Save;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\DTO\CategorizationRequest\SaveHotelCategorizationRequestDTO;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Hotel\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\SaveCriteria;
use App\Modules\Hotel\UseCases\CategorizationRequest\Form\Handlers\GetCategorizationApplication;
use App\Modules\Hotel\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\DefineNameOfApplicationModel;
use App\Modules\Hotel\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\Checking\CheckCategorizationCriterias;

final class CreateCategorizationRequestAsDraft implements CaseHandler
{
    private SaveHotelCategorizationRequestDTO $categorizationRequestDTO;

    public function __construct(SaveHotelCategorizationRequestDTO $categorizationRequestDTO)
    {
        $this->categorizationRequestDTO = $categorizationRequestDTO;
    }

    public function handle(): CategorizationApplication
    {
        $this->checkRequest();

        $this->createCategorizationApplication();

        DB::transaction(function () {
            (new SaveCriteria($this->categorizationRequestDTO))->handle();
        });

        return (new GetCategorizationApplication($this->categorizationRequestDTO->categorizationApplication->uuid))->handle();
    }

    private function createCategorizationApplication(): void
    {
        $this->categorizationRequestDTO->categorizationApplication = CategorizationApplication::create([
            'user_uuid' => Auth::id(),
            'filing_status' => CategorizationApplication::FILING_STATUS_THE_DRAFT,
            'review_status' => CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_SUBMISSION,
            'categorization_name' => (new DefineNameOfApplicationModel($this->categorizationRequestDTO))->handle(),
        ]);
    }

    private function checkRequest(): void
    {
        $this->categorizationRequestDTO = (new CheckCategorizationCriterias($this->categorizationRequestDTO))->handle();
    }
}
