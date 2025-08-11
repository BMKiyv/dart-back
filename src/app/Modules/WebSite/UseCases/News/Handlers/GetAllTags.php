<?php

namespace App\Modules\WebSite\UseCases\News\Handlers;

use Illuminate\Support\Collection;
use App\Modules\WebSite\Models\News;
use Illuminate\Support\Facades\Cache;
use App\Modules\Core\UseCases\CaseHandler;

final class GetAllTags implements CaseHandler
{
    public function handle()
    {
        return Cache::remember('web_site_news_tags', 10, function () {
            return $this->getRawTags();
        });
    }

    private function getRawTags(): Collection
    {
        $builder = (new News)->disablePresenter()->newQuery();
        $builder = $builder->selectRaw('DISTINCT JSONB_ARRAY_ELEMENTS_TEXT(tags) AS tag');
        return $builder->pluck('tag');
    }
}
