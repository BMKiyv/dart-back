<?php

namespace App\Modules\Authorization\UseCases\Authorization\Handlers;

use App\Modules\Authorization\Models\User;
use App\Modules\Core\UseCases\CaseHandler;

final class GetUserByUUID implements CaseHandler
{
    private string $user_uuid;

    public function __construct(string $user_uuid)
    {
        $this->user_uuid = $user_uuid;
    }

    /**
     * @return User
     */
    public function handle(): User
    {
        return User::find($this->user_uuid);
    }
}
