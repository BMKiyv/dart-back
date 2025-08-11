<?php

namespace App\Modules\ContentAdministrator\UseCases\News\CRUD\Handlers;

use App\Modules\WebSite\Models\News;
use App\Modules\Core\UseCases\CaseHandler;

final class Get implements CaseHandler
{
    private string $uuid;

    public function __construct(string $uuid)
    {
        $this->uuid = $uuid;
    }

    public function handle(): News
    {
        return News::find($this->uuid);
    }
}
