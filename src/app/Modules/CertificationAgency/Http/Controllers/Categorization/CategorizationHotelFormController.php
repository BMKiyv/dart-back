<?php

namespace App\Modules\CertificationAgency\Http\Controllers\Categorization;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\CertificationAgency\DTO\CategorizationRequest\SaveHotelCategorizationRequestDTO;
use App\Modules\CertificationAgency\DTO\CategorizationRequest\EditHotelCategorizationRequestDTO;
use App\Modules\CertificationAgency\Http\Requests\CategorizationRequest\EditCategorizationRequest;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\CategorizationRequestService;
use App\Modules\CertificationAgency\Http\Requests\CategorizationRequest\CreateFullCategorizationRequest;
use App\Modules\CertificationAgency\Http\Requests\CategorizationRequest\GetStructureForRenderingFormRequest;
use App\Modules\CertificationAgency\Http\Requests\CategorizationRequest\GetCategorizationApplicationRequest;
// use App\Modules\Hotel\Http\Requests\CategorizationRequest\SignCategorizationApplicationRequest;
use App\Modules\CertificationAgency\Http\Requests\CategorizationRequest\AddCategorizationRequestInDraftRequest;
use App\Modules\CertificationAgency\Http\Requests\CategorizationRequest\DeleteCategorizationApplicationRequest;

final class CategorizationHotelFormController extends BaseController
{
    protected CategorizationRequestService $service;

    public function __construct()
    {
        $this->service = new CategorizationRequestService;

        $this->middleware("auth", ['only' => ['getStructureForRenderingForm']]);
        $this->middleware("logging", [
            'only' => [
                'createFullCategorizationRequest',
                'createCategorizationRequestAsDraft',
                'editCategorizationRequest',
                'signCategorizationRequest',
                'deleteCategorizationApplication',
            ],
        ]);
    }

    public function getStructureForRenderingForm(GetStructureForRenderingFormRequest $request): JsonResponse
    {
        $structure = $this->service->getStructureForRenderingForm($request->input('categorization_application_uuid'));

        return $this->response('Structure for rendering form!', compact('structure'));
    }

    public function getCategorizationApplication(GetCategorizationApplicationRequest $request): JsonResponse
    {
        $categorization_application = $this->service->getCategorizationApplication($request->input('categorization_application_uuid'));

        return $this->response('Hotel. Categorization application!', compact('categorization_application'));
    }

    public function createFullCategorizationRequest(CreateFullCategorizationRequest $request): JsonResponse
    {
        /** @var SaveHotelCategorizationRequestDTO $categorizationRequestDTO */
        $categorizationRequestDTO = SaveHotelCategorizationRequestDTO::fromArray($request->validated());

        $categorization_application = $this->service->createFullCategorizationRequest($categorizationRequestDTO);

        $this->actionForLogging = 'created_full_categorization_request';
        return $this->response('Hotel. Categorization request created!', compact('categorization_application'));
    }

    public function createCategorizationRequestAsDraft(AddCategorizationRequestInDraftRequest $request): JsonResponse
    {
        $request->checkIfCreationIsAllowed();

        /** @var SaveHotelCategorizationRequestDTO $categorizationRequestDTO */
        $categorizationRequestDTO = SaveHotelCategorizationRequestDTO::fromArray($request->validated());

        $categorization_application = $this->service->createCategorizationRequestAsDraft($categorizationRequestDTO);

        $this->actionForLogging = 'created_categorization_request_as_draft';
        return $this->response('Hotel. Categorization request added in draft!', compact('categorization_application'));
    }

    public function editCategorizationRequest(EditCategorizationRequest $request): JsonResponse
    {

        /** @var EditHotelCategorizationRequestDTO $categorizationRequestDTO */
        $categorizationRequestDTO = EditHotelCategorizationRequestDTO::fromArray($this->convertArrayKeysToCamelCase($request->validated()));

        $categorization_application = $this->service->editCategorizationRequest($categorizationRequestDTO);

        $this->actionForLogging = 'edited_full_categorization_request';
        return $this->response('Hotel. Categorization request edited!', compact('categorization_application'));
    }

//     public function signCategorizationRequest(SignCategorizationApplicationRequest $request): JsonResponse
//     {
//         $request->checkIsAllowed();

//         $categorization_application = $this->service->signCategorizationRequest(
//             $request->input('raw_sign'),
//             $request->input('categorization_application_uuid')
//         );

//         $this->actionForLogging = 'signed_categorization_request';
//         return $this->response('Hotel. Categorization request successfully signed!', compact('categorization_application'));
//     }

    public function deleteCategorizationApplication(DeleteCategorizationApplicationRequest $request): JsonResponse
    {
        $this->service->deleteCategorizationApplication($request->input('categorization_application_uuid'));

        $this->actionForLogging = 'deleted_categorization_request';
        return $this->response('Hotel. Categorization application deleted!');
    }

    public function generationPDF(GetCategorizationApplicationRequest $request)
    {
        $report = $this->service->generationPDF($request->input('categorization_application_uuid'));

        return $report;
        return response()->download($report);

        return $this->response('Hotel. Categorization application deleted!');
    }
}
