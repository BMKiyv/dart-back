<?php

namespace App\Modules\AccessAdministrator\Mails;

use App\Modules\Core\Mails\BaseMail;
use App\Modules\Authorization\Models\User;

final class UserRegistration extends BaseMail
{
    protected User $user;
    protected string $password;

    public function __construct(User $user, $password)
    {
        $this->user = $user;
        $this->password = $password;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build(): UserRegistration
    {
        return $this->view('access_administrator::mails.user_registration')->with([
            'full_name' => @$this->user->role()->value('full_name'),
            'user' => $this->user->toArray(),
            'password' => $this->password,
            'url' => $this->getAssetsURls(),
        ]);
    }
}
