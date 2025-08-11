<?php

namespace App\Modules\TourOperator\Observers;

use Illuminate\Support\Facades\Auth;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;

final class ReportObserver
{
    public function created(Report $report)
    {
        $report->history()->create([
            'user_uuid' => Auth::id(),
            'new_status' => $report->getAttribute('review_status')
        ]);
    }

    public function updated(Report $report)
    {
        if($report->isDirty('review_status')) {
            $report->history()->create([
                'user_uuid' => Auth::id(),
                'old_status' => $report->getOriginal('review_status'),
                'new_status' => $report->getAttribute('review_status'),
            ]);
        }
    }
}
