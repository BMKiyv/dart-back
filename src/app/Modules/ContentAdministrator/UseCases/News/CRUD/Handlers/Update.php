<?php

namespace App\Modules\ContentAdministrator\UseCases\News\CRUD\Handlers;

use App\Modules\ContentAdministrator\DTO\News\UpdateNewsDTO;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\WebSite\Models\News;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final class Update implements CaseHandler
{
    private News $news;
    private UpdateNewsDTO $updateNewsDTO;

    public function __construct(UpdateNewsDTO $updateNewsDTO)
    {
        $this->updateNewsDTO = $updateNewsDTO;
    }

    public function handle(): News
    {
        $this->updateNewsDTO->author_uuid = Auth::id();

        DB::transaction(function () {
            $this->news = News::find($this->updateNewsDTO->uuid);

            $this->changeTheMainNewsIfNeeded();

            $this->news->update($this->updateNewsDTO->getDataExceptImage());

            if (isset($this->updateNewsDTO->image)) {
                $this->news->media()->first()->delete();
                $this->news->addMedia($this->updateNewsDTO->image)->toMediaCollection();
            }
        });

        $this->news->refresh();

        return $this->news;
    }

    protected function changeTheMainNewsIfNeeded(): void
    {
        if(isset($this->updateNewsDTO->main) and $this->updateNewsDTO->main) {
            News::query()
                ->where('uuid', '!=', $this->updateNewsDTO->uuid)
                ->where('main', true)
                ->update(['main' => false]);
        }
    }
}
