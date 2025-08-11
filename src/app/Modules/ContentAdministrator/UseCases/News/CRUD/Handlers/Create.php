<?php

namespace App\Modules\ContentAdministrator\UseCases\News\CRUD\Handlers;

use App\Modules\ContentAdministrator\DTO\News\CreateNewsDTO;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\WebSite\Models\News;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final class Create implements CaseHandler
{
    private News $news;
    private CreateNewsDTO $createNewsDTO;

    public function __construct(CreateNewsDTO $createNewsDTO)
    {
        $this->createNewsDTO = $createNewsDTO;
    }

    public function handle(): News
    {
        $this->createNewsDTO->author_uuid = Auth::id();

        DB::transaction(function () {
            $this->changeTheMainNewsIfNeeded();

            $this->news = News::create($this->createNewsDTO->getDataExceptImage());

            $this->news->addMedia($this->createNewsDTO->getImage())->toMediaCollection();
        });

        $this->news->refresh();

        return $this->news;
    }

    protected function changeTheMainNewsIfNeeded(): void
    {
        if($this->createNewsDTO->main) {
            News::query()
                ->where('main', true)
                ->update(['main' => false]);
        }
    }
}
