<?php

namespace App\Modules\DeputyPresidingCommissioner\UseCases\Hotel\CategorizationApplications\Operation\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Core\Presenter\EloquentPresenter;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Hotel\UseCases\CategorizationRequest\Form\CategorizationRequestService;
use App\Modules\DeputyPresidingCommissioner\Presenters\Hotel\CategorizationApplicationPresenter;

final class GetCategorizationApplication implements CaseHandler
{
    private string $categorizationApplicationUUID;

    public function __construct(string $categorizationApplicationUUID)
    {
        $this->categorizationApplicationUUID = $categorizationApplicationUUID;
    }

    public function handle(): CategorizationApplication
    {
        EloquentPresenter::setPresenter(CategorizationApplication::class, CategorizationApplicationPresenter::class);

        return (new CategorizationRequestService)->getCategorizationApplication($this->categorizationApplicationUUID);
    }
}
