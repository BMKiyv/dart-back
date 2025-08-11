<?php

namespace App\Modules\Dart\Jobs\Notify;

use App\Modules\Core\Jobs\BaseJob;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\PresidingCommissioner\Models\PresidingCommissioner;
use App\Modules\SecretaryOfTheCommission\Models\SecretaryOfTheCommission;
use App\Modules\Dart\Notifications\TourOperator\Report\DartApprovedTheReport;
use App\Modules\DeputyPresidingCommissioner\Models\DeputyPresidingCommissioner;

final class NotifyCommissionOfANewReport extends BaseJob
{
    private Report $report;

    public function __construct(Report $report)
    {
        $this->report = $report;
    }

    public function handle(): void
    {
        foreach (PresidingCommissioner::cursor() as $presidingCommissioner) {
            $presidingCommissioner->user->notify(new DartApprovedTheReport($this->report));
        }

        foreach (DeputyPresidingCommissioner::cursor() as $deputyPresidingCommissioner) {
            $deputyPresidingCommissioner->user->notify(new DartApprovedTheReport($this->report));
        }

        foreach (SecretaryOfTheCommission::cursor() as $secretary) {
            $secretary->user->notify(new DartApprovedTheReport($this->report));
        }
    }
}
