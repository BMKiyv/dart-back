<?php

namespace App\Modules\Authorization\UseCases\Authorization\Handlers;

use App\Modules\Authorization\Rules\IsAllowedToSetECPForSignIn;
use App\Modules\Authorization\Models\UserAuthorizationByECP;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Support\Facades\Auth;

final class SetECPKeyForSignIn implements CaseHandler
{
    protected string $rawSign;

    public function __construct(string $rawSign)
    {
        $this->rawSign = $rawSign;
    }

    public function handle(): void
    {
        $theUniqueCode = (new GetUniqueCodeFromECP($this->rawSign))->handle();

        (new IsAllowedToSetECPForSignIn($theUniqueCode))->check();

        UserAuthorizationByECP::updateOrCreate(['user_uuid' => Auth::id()], ['key' => $theUniqueCode]);

        $this->updateFlagInModelTheUser();
    }

    private function updateFlagInModelTheUser(): void
    {
        Auth::user()->update(['is_has_ecp' => true]);
    }
}
