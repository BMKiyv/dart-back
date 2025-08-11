<?php

namespace App\Modules\ContentAdministrator\UseCases\Presentation\HandlingPresentation\Handlers;

use App\Modules\ContentAdministrator\Models\Presentation;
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
        return Presentation::find($this->uuid)->delete();
    }
}
