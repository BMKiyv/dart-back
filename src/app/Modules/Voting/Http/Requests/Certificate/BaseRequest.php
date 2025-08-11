<?php

namespace App\Modules\Voting\Http\Requests\Certificate;

use Illuminate\Support\Facades\Auth;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\Http\Requests\FormRequest;

abstract class BaseRequest extends FormRequest
{
    public function checkIfAllowed(): void
    {
        /** @var $user User */
        $user = Auth::user();

        $ignoringRoles = [
            User::ROLE_THE_PRESIDING_COMMISSIONER,
            User::ROLE_THE_DEPUTY_PRESIDING_COMMISSIONER,
            User::ROLE_THE_SECRETARY_OF_THE_COMMISSION,
        ];

        if(in_array($user->getAttribute('role'), $ignoringRoles)) {
            return;
        }

        $this->throwValidationException([
            'user' => 'Access error!',
        ]);
    }
}
