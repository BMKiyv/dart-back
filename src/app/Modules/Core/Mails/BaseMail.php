<?php

namespace App\Modules\Core\Mails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

abstract class BaseMail extends Mailable
{
    use Queueable, SerializesModels;

    public function getAssetsURls(): array
    {
        return [
            'logo' => url('storage/mail/img/logo.png'),
            'background' => url('storage/mail/img/background.png'),
            'web_site' => config('app.web_site'),
        ];
    }
}
