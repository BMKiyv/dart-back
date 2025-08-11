<?php

namespace App\Modules\Dart\Notifications\TourOperator\Report;

use Illuminate\Bus\Queueable;
use App\Modules\Authorization\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\Dart\Mails\TourOperator\Report\TourOperatorSubmittedReportToDart as Mail;

final class TourOperatorSubmittedReportToDart extends Notification implements ShouldQueue
{
    use Queueable;

    private Report $report;

    public function __construct(Report $report)
    {
        $this->report = $report;
    }

    public function via(): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): Mail
    {
        return (new Mail($notifiable, $this->report))
            ->to($notifiable->getAttribute('email'))
            ->subject('Звіт Туроператора');
    }
}
