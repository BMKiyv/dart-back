<?php

namespace App\Modules\Hotel\Jobs\Notify;

use App\Modules\Core\Jobs\BaseJob;
use App\Modules\Dart\Models\Dart;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Dart\Notifications\Hotel\CategorizationApplication\HotelSubmittedACategorizationApplicationToDart;

final class NotifyDartOfANewCategorizationApplication extends BaseJob
{
    private CategorizationApplication $categorizationApplication;

    public function __construct(CategorizationApplication $categorizationApplication)
    {
        $this->categorizationApplication = $categorizationApplication;
    }

    public function handle(): void
    {
        foreach (Dart::cursor() as $dart) {
            $dart->user->notify(new HotelSubmittedACategorizationApplicationToDart($this->categorizationApplication));
        }
    }
}
