<?php

namespace App\Modules\AccessAdministrator\Notifications;

use Illuminate\Bus\Queueable;
use App\Modules\Authorization\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Modules\AccessAdministrator\Mails\UserRegistration as Mail;

final class UserRegistration extends Notification implements ShouldQueue
{
    use Queueable;

    private User $user;
    private string $password;

    public function __construct(User $user, string $password)
    {
        $this->user = $user;
        $this->password = $password;
    }

    public function via(): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): Mail
    {
        return (new Mail($notifiable, $this->password))
            ->to($notifiable->getAttribute('email'))
            ->subject('Реєстрація');
    }
}
