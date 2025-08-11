<?php

namespace App\Modules\ContentAdministrator\Http\Controllers\Presentation;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\ContentAdministrator\DTO\Presentations\CreatePresentationDTO;
use App\Modules\ContentAdministrator\DTO\Presentations\UpdatePresentationDTO;
use App\Modules\ContentAdministrator\Http\Requests\Presentation\GetPresentationRequest;
use App\Modules\ContentAdministrator\Http\Requests\Presentation\CreatePresentationRequest;
use App\Modules\ContentAdministrator\Http\Requests\Presentation\UpdatePresentationRequest;
use App\Modules\ContentAdministrator\UseCases\Presentation\HandlingPresentation\PresentationService;

final class PresentationController extends BaseController
{
    protected PresentationService $service;

    public function __construct()
    {
        $this->service = new PresentationService;

        $this->middleware('logging', [
            'except' => 'get',
        ]);
    }

    public function get(GetPresentationRequest $request): JsonResponse
    {
        $presentation = $this->service->get($request->input('uuid'));

        return $this->response('Presentation!', compact('presentation'));
    }

    public function delete(GetPresentationRequest $request): JsonResponse
    {
        $this->service->delete($request->input('uuid'));

        $this->actionForLogging = 'presentation_deleted';
        return $this->response('Presentation deleted!');
    }

    public function create(CreatePresentationRequest $request): JsonResponse
    {
        $presentationDTO = CreatePresentationDTO::fromArray($request->validated());

        $presentation = $this->service->create($presentationDTO);

        $this->actionForLogging = 'presentation_created';
        return $this->response('Presentation created!', compact('presentation'));
    }

    public function update(UpdatePresentationRequest $request): JsonResponse
    {
        $presentationDTO = UpdatePresentationDTO::fromArray($request->validated());

        $presentation = $this->service->update($presentationDTO);

        $this->actionForLogging = 'presentation_updated';
        return $this->response('Presentation updated!', compact('presentation'));
    }
}
