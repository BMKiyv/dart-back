<?php

namespace App\Modules\ContentAdministrator\Http\Controllers\ResearchFile;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\ContentAdministrator\DTO\ResearchFiles\CreateResearchFileDTO;
use App\Modules\ContentAdministrator\DTO\ResearchFiles\UpdateResearchFileDTO;
use App\Modules\ContentAdministrator\Http\Requests\ResearchFile\GetResearchFileRequest;
use App\Modules\ContentAdministrator\Http\Requests\ResearchFile\CreateResearchFileRequest;
use App\Modules\ContentAdministrator\Http\Requests\ResearchFile\UpdateResearchFileRequest;
use App\Modules\ContentAdministrator\UseCases\ResearchFile\HandlingResearchFile\ResearchFileService;

final class ResearchFileController extends BaseController
{
    protected ResearchFileService $service;

    public function __construct()
    {
        $this->service = new ResearchFileService;

        $this->middleware('logging', [
            'except' => 'get',
        ]);
    }

    public function get(GetResearchFileRequest $request): JsonResponse
    {
        $researchFile = $this->service->get($request->input('uuid'));

        return $this->response('ResearchFile!', compact('researchFile'));
    }

    public function delete(GetResearchFileRequest $request): JsonResponse
    {
        $this->service->delete($request->input('uuid'));

        $this->actionForLogging = 'research_file_deleted';
        return $this->response('ResearchFile deleted!');
    }

    public function create(CreateResearchFileRequest $request): JsonResponse
    {
        $researchFileDTO = CreateResearchFileDTO::fromArray($request->validated());

        $researchFile = $this->service->create($researchFileDTO);

        $this->actionForLogging = 'research_file_created';
        return $this->response('ResearchFile created!', compact('researchFile'));
    }

    public function update(UpdateResearchFileRequest $request): JsonResponse
    {
        $researchFileDTO = UpdateResearchFileDTO::fromArray($request->validated());

        $researchFile = $this->service->update($researchFileDTO);

        $this->actionForLogging = 'research_file_updated';
        return $this->response('ResearchFile updated!', compact('researchFile'));
    }
}
