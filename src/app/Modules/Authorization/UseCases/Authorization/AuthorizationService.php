<?php

namespace App\Modules\Authorization\UseCases\Authorization;

use App\Modules\Authorization\Models\User;
use App\Modules\Authorization\UseCases\Authorization\Handlers\Logout;
use App\Modules\Authorization\DTO\SignIn\ResponseFromSignInHandlerDTO;
use App\Modules\Authorization\UseCases\Authorization\Handlers\RefreshToken;
use App\Modules\Authorization\UseCases\Authorization\Handlers\GetUserByUUID;
use App\Modules\Authorization\UseCases\Authorization\Handlers\SignInThroughECP;
use App\Modules\Authorization\UseCases\Authorization\Handlers\SetECPKeyForSignIn;
use App\Modules\Authorization\UseCases\Authorization\Handlers\GetAuthorizationUser;
use App\Modules\Authorization\UseCases\Authorization\Handlers\DeleteUniqueCodeFromECP;
use App\Modules\Authorization\UseCases\Authorization\Handlers\SignInThroughBasicCredentials;

final class AuthorizationService
{
    public function signInThroughBasicCredentials(string $email, string $password): ResponseFromSignInHandlerDTO
    {
        return (New SignInThroughBasicCredentials($email, $password))->handle();
    }

    public function signInThroughECP(string $rawSign): ResponseFromSignInHandlerDTO
    {
        return (New SignInThroughECP($rawSign))->handle();
    }

    public function setECPKeyForSignIn(string $rawSign): void
    {
        (new SetECPKeyForSignIn($rawSign))->handle();
    }

    public function deleteUniqueCodeFromECP(): void
    {
        (new DeleteUniqueCodeFromECP)->handle();
    }

    public function logout(): void
    {
        (New Logout)->handle();
    }

    public function refreshToken(): string
    {
        return (New RefreshToken)->handle();
    }

    public function getAuthorizationUser(): User
    {
        return (New GetAuthorizationUser)->handle();
    }

    public function getUserByUUID(string $user_uuid): User
    {
        return (New GetUserByUUID($user_uuid))->handle();
    }
}
