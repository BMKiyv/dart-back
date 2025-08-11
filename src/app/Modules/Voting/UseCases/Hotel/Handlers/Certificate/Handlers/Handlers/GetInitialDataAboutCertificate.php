<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\Certificate\Handlers\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Voting\Presenters\Certificate\InitialDataAboutCertificatePresenter;

final class GetInitialDataAboutCertificate implements CaseHandler
{
    private string $categorizationApplicationUUID;

    public function __construct(string $categorizationApplicationUUID)
    {
        $this->categorizationApplicationUUID = $categorizationApplicationUUID;
    }

    public function handle(): array
    {
        return (new CategorizationApplication)
            ->setPresenterClass(InitialDataAboutCertificatePresenter::class)
            ->newQuery()
            ->with('criteria')
            ->find($this->categorizationApplicationUUID)
            ->toArray();

    }
}
