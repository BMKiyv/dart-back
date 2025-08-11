<?php

namespace App\Modules\WebSite\UseCases\News\Handlers;

use App\Modules\WebSite\Models\News;
use Illuminate\Support\Facades\Cache;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\WebSite\Presenters\News\NewsMinPresenter;

final class GetAllNews implements CaseHandler
{
    private ?string $tag;

    public function __construct(?string $tag)
    {
        $this->tag = $tag;
    }

    public function handle(): Collection
    {
        return Cache::remember('web_site_news_with_tag_'.$this->tag, 10, function () {
            return $this->getRawNews();
        });
    }

    private function getRawNews(): Collection
    {
        $builder = new News;
        $builder = $builder->setPresenterClass(NewsMinPresenter::class);
        $builder = $builder->newQuery()->when($this->tag, function ($builder) {
           $builder->whereRaw('tags ?? ?', [$this->tag]);
        });
        $builder = $builder->orderByDesc('main');
        $builder = $builder->orderByDesc('created_at');

        return $builder->get();
    }
}
