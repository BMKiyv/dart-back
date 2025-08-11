<?php

namespace App\Modules\Authorization\UseCases\Authorization\Handlers;

use App\Modules\Authorization\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\AuthenticationException;
use App\Modules\Core\UseCases\CaseHandler;

final class GetAuthorizationUser implements CaseHandler
{
    /**
     * @return User
     *
     * @throws AuthenticationException
     */
    public function handle(): User
    {
        /* @var User $user */
        $user = Auth::user();

        if(! $user) {
            throw new AuthenticationException();
        }

        return $user;
    }
}
