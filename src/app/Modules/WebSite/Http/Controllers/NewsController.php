<?php

namespace App\Modules\WebSite\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Modules\WebSite\UseCases\News\NewsService;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\WebSite\Http\Requests\News\GetNewsRequest;

final class NewsController extends BaseController
{
    protected NewsService $service;

    public function __construct()
    {
        $this->service = new NewsService;
    }

    public function getAllNews(GetNewsRequest $request): JsonResponse
    {
        $news = $this->service->getAllNews($request->input('tag'));

        return $this->response('News!', compact('news'));
    }

    public function getLatestNews(): JsonResponse
    {
        $news = $this->service->getLatestNews();

        return $this->response('Recent news!', compact('news'));
    }

    public function getAllTags(): JsonResponse
    {
        $tags = $this->service->getAllTags();

        return $this->response('Tags of news!', compact('tags'));
    }
}
