<?php

namespace App\Modules\WebSite\UseCases\News;

use Illuminate\Support\Collection;
use App\Modules\WebSite\UseCases\News\Handlers\GetAllTags;
use App\Modules\WebSite\UseCases\News\Handlers\GetAllNews;
use App\Modules\WebSite\UseCases\News\Handlers\GetLatestNews;

final class NewsService
{
    public function getAllTags()
    {
        return (new getAllTags)->handle();
    }

    public function getAllNews(?string $tag): Collection
    {
        return (new GetAllNews($tag))->handle();
    }

    public function getLatestNews(): Collection
    {
        return (new GetLatestNews)->handle();
    }
}
