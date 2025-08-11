<?php

namespace App\Modules\Dart\Mails\TourOperator\Report;

use Illuminate\Support\Str;
use App\Modules\Core\Mails\BaseMail;
use App\Modules\Authorization\Models\User;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;

final class TourOperatorSubmittedReportToDart extends BaseMail
{
    protected User $user;
    protected Report $report;

    public function __construct(User $user, Report $report)
    {
        $this->user = $user;
        $this->report = $report;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build(): TourOperatorSubmittedReportToDart
    {
        return $this->view('dart::mails.tour_operator.report.tour_operator_submitted_report_to_dart')->with([
            'user' => $this->user->toArray(),
            'tourOperator' => $this->report->getRelationValue('tourOperator')->toArray(),
            'url' => array_merge($this->getAssetsURls(), [
                'view_report' => Str::replace('{uuid}', $this->report->getAttribute('uuid'), config('dart.link_to_report_of_tour_operator_for_dart'))
            ]),
        ]);
    }
}
