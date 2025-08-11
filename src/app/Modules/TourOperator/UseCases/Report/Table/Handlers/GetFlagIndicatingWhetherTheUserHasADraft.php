<?php

namespace App\Modules\TourOperator\UseCases\Report\Table\Handlers;

use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Support\Facades\Auth;

final class GetFlagIndicatingWhetherTheUserHasADraft implements CaseHandler
{
    public function handle(): bool
    {
        return Report::query()
            ->where('user_uuid', Auth::id())
            ->where('filing_status', Report::FILING_STATUS_THE_DRAFT)
            ->exists();
    }
}
