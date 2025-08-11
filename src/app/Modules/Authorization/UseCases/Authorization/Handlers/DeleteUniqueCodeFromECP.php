<?php

namespace App\Modules\Authorization\UseCases\Authorization\Handlers;

use App\Modules\Authorization\Models\UserAuthorizationByECP;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Support\Facades\Auth;

final class DeleteUniqueCodeFromECP implements CaseHandler
{
    public function handle(): void
    {
        $userAuthorizationByECP = UserAuthorizationByECP::where('user_uuid', Auth::id())->first();

        if(is_null($userAuthorizationByECP)) {
            $this->throwException();
        }

        $userAuthorizationByECP->delete();

        $this->updateFlagInModelTheUser();
    }

    private function updateFlagInModelTheUser(): void
    {
        Auth::user()->update(['is_has_ecp' => false]);
    }

    private function throwException(): void
    {
        (new FormRequest)->throwValidationException(
            [
                'key' => 'No registered key!',
            ],
        );
    }
}
