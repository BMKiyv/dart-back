<?php

namespace App\Modules\Authorization\Rules;

use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Authorization\Models\UserAuthorizationByECP;

final class IsAllowedToSetECPForSignIn
{
    private string $uniqueCode;

    public function __construct(string $uniqueCode)
    {
        $this->uniqueCode = $uniqueCode;
    }

    public function check()
    {
        $existsUserWithThisCode = UserAuthorizationByECP::where('key', $this->uniqueCode)->exists();

        if ($existsUserWithThisCode) {
            (new FormRequest)->throwValidationException(
                [
                    'key' => 'Unable to register this key!',
                ],
            );
        }
    }
}
