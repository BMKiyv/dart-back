<?php

namespace App\Modules\ContentAdministrator\Http\Controllers\News;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\ContentAdministrator\DTO\News\UpdateNewsDTO;
use App\Modules\ContentAdministrator\DTO\News\CreateNewsDTO;
use App\Modules\ContentAdministrator\UseCases\News\CRUD\CRUDService;
use App\Modules\ContentAdministrator\Http\Requests\News\GetNewsRequest;
use App\Modules\ContentAdministrator\Http\Requests\News\UpdateNewsRequest;
use App\Modules\ContentAdministrator\Http\Requests\News\CreateNewsRequest;
use App\Modules\ContentAdministrator\Http\Requests\News\DeleteNewsRequest;

final class NewsController extends BaseController
{
    protected CRUDService $service;

    public function __construct()
    {
        $this->service = new CRUDService;

        $this->middleware('logging', [
            'except' => 'get',
        ]);
    }

    public function get(GetNewsRequest $request): JsonResponse
    {
        $news = $this->service->get($request->input('uuid'));

        return $this->response('News!', compact('news'));
    }

    public function create(CreateNewsRequest $request): JsonResponse
    {
        $data = CreateNewsDTO::fromArray($request->validated());

        $news = $this->service->create($data);

        $this->actionForLogging = 'news_created';
        return $this->response('News created!', compact('news'));
    }

    public function update(UpdateNewsRequest $request): JsonResponse
    {
        $data = UpdateNewsDTO::fromArray($request->validated());

        $news = $this->service->update($data);

        $this->actionForLogging = 'news_updated';
        return $this->response('News updated!', compact('news'));
    }

    public function delete(DeleteNewsRequest $request): JsonResponse
    {
        $this->service->delete($request->input('uuid'));

        $this->actionForLogging = 'news_deleted';
        return $this->response("News deleted!");
    }
}
