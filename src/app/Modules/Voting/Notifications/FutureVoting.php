<?php

namespace App\Modules\Voting\Notifications;

use Illuminate\Bus\Queueable;
use App\Modules\Authorization\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Modules\Voting\Mails\FutureVoting as Mail;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;

final class FutureVoting extends Notification implements ShouldQueue
{
    use Queueable;

    private VotingForHotelCategorization $voting;

    public function __construct(VotingForHotelCategorization $voting)
    {
        $this->voting = $voting;
    }

    public function via(): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): Mail
    {
        return (new Mail($notifiable, $this->voting))
            ->to($notifiable->getAttribute('email'))
            ->subject('Призначення дати голосування');
    }
}
