<?php

namespace App\Modules\Dart\Notifications\Hotel\CategorizationApplication;

use Illuminate\Bus\Queueable;
use App\Modules\Authorization\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Dart\Mails\Hotel\CategorizationApplication\DartSubmittedACategorizationApplicationToCommission as Mail;

final class DartSubmittedACategorizationApplicationToCommission extends Notification implements ShouldQueue
{
    use Queueable;

    private CategorizationApplication $categorizationApplication;

    public function __construct(CategorizationApplication $categorizationApplication)
    {
        $this->categorizationApplication = $categorizationApplication;
    }

    public function via(): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): Mail
    {
        return (new Mail($notifiable, $this->categorizationApplication))
            ->to($notifiable->getAttribute('email'))
            ->subject('Заявка зі зміни категорії');
    }
}
