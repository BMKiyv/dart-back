<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Table\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use Illuminate\Support\Facades\Auth;

final class GetFlagIndicatingWhetherTheUserHasADraft implements CaseHandler
{
    public function handle(): bool
    {
        return CategorizationApplication::query()
            ->where('certification_agency_uuid', Auth::id())
            ->where('filing_status', CategorizationApplication::FILING_STATUS_THE_DRAFT)
            ->exists();
    }
}
