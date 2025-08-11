<?php

namespace App\Modules\Authorization\UseCases\Authorization\Handlers;

use App\Modules\Authorization\Models\UserAuthorizationByECP;
use App\Modules\Core\UseCases\CaseHandler;

class SetECPKeyForSignInDuringSignUp implements CaseHandler
{
    protected string $userUuid;

    protected string $theUniqueCode;

    public function __construct(string $userUuid, string $theUniqueCode)
    {
        $this->userUuid = $userUuid;
        $this->theUniqueCode = $theUniqueCode;
    }

    public function handle(): UserAuthorizationByECP
    {
        return UserAuthorizationByECP::create([
            'user_uuid' => $this->userUuid,
            'key' => $this->theUniqueCode,
        ]);
    }
}