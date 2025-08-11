<?php

namespace App\Modules\Authorization\UseCases\Authorization\Handlers;

use App\Modules\Authorization\DTO\SignIn\ResponseFromSignInHandlerDTO;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Support\Facades\Auth;

final class SignInThroughBasicCredentials implements CaseHandler
{
    protected string $email;
    protected string $password;

    /**
     * @param string $email
     * @param string $password
     */
    public function __construct(string $email, string $password)
    {
        $this->email = $email;
        $this->password = $password;
    }

    public function handle(): ResponseFromSignInHandlerDTO
    {
        $user = null;
        $token = Auth::attempt(
            [
                'email' => $this->email,
                'password' => $this->password,
                'is_active' => true,
            ]
        );

        if($token) {
            $user = User::query()->where('email', $this->email)->first();
        }
        $success = isset($user);

        return ResponseFromSignInHandlerDTO::fromArray(compact('success', 'token', 'user'));
    }
}
