<?php

namespace App\Modules\ContentAdministrator\UseCases\ResearchFile\HandlingResearchFile\Handlers;

use App\Modules\ContentAdministrator\Models\ResearchFile;
use App\Modules\Core\UseCases\CaseHandler;

final class Delete implements CaseHandler
{
    private string $uuid;

    public function __construct(string $uuid)
    {
        $this->uuid = $uuid;
    }

    public function handle(): bool
    {
        return ResearchFile::find($this->uuid)->delete();
    }
}
