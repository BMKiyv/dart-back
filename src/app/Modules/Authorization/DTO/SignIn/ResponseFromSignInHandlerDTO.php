<?php

namespace App\Modules\Authorization\DTO\SignIn;

use App\Modules\Core\DTO\BaseDTO;
use App\Modules\Authorization\Models\User;

final class ResponseFromSignInHandlerDTO extends BaseDTO
{
    protected bool $success;
    protected ?string $token;
    protected ?User $user;

    /**
     * @return bool
     */
    public function isSuccess(): bool
    {
        return $this->success;
    }

    /**
     * @return string|null
     */
    public function getToken(): ?string
    {
        return $this->token;
    }

    /**
     * @return User|null
     */
    public function getUser(): ?User
    {
        return $this->user;
    }
}
