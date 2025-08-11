<?php

namespace App\Modules\WebSite\UseCases\News\Handlers;

use App\Modules\WebSite\Models\News;
use Illuminate\Support\Facades\Cache;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\WebSite\Presenters\News\NewsMinPresenter;

final class GetLatestNews implements CaseHandler
{
    public function handle(): Collection
    {
        return Cache::remember('web_site_news_latest', 5, function () {
            return $this->getRawNews();
        });
    }

    private function getRawNews(): Collection
    {
        $builder = new News;
        $builder = $builder->setPresenterClass(NewsMinPresenter::class);
        $builder = $builder->take(3);
        $builder = $builder->orderByDesc('created_at');
        $builder = $builder->orderByDesc('main');

        return $builder->get();
    }
}
