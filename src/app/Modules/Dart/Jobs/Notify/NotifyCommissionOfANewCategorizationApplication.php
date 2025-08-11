<?php

namespace App\Modules\Dart\Jobs\Notify;

use App\Modules\Core\Jobs\BaseJob;
use App\Modules\PresidingCommissioner\Models\PresidingCommissioner;
use App\Modules\SecretaryOfTheCommission\Models\SecretaryOfTheCommission;
use App\Modules\DeputyPresidingCommissioner\Models\DeputyPresidingCommissioner;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Dart\Notifications\Hotel\CategorizationApplication\DartSubmittedACategorizationApplicationToCommission;

final class NotifyCommissionOfANewCategorizationApplication extends BaseJob
{
    private CategorizationApplication $categorizationApplication;

    public function __construct(CategorizationApplication $categorizationApplication)
    {
        $this->categorizationApplication = $categorizationApplication;
    }

    public function handle(): void
    {
        foreach (PresidingCommissioner::cursor() as $presidingCommissioner) {
            $presidingCommissioner->user->notify(new DartSubmittedACategorizationApplicationToCommission($this->categorizationApplication));
        }

        foreach (DeputyPresidingCommissioner::cursor() as $deputyPresidingCommissioner) {
            $deputyPresidingCommissioner->user->notify(new DartSubmittedACategorizationApplicationToCommission($this->categorizationApplication));
        }

        foreach (SecretaryOfTheCommission::cursor() as $secretary) {
            $secretary->user->notify(new DartSubmittedACategorizationApplicationToCommission($this->categorizationApplication));
        }
    }
}
