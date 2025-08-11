<?php

namespace App\Modules\Authorization\UseCases\Authorization\Handlers;

use Illuminate\Support\Facades\Auth;
use App\Modules\Core\UseCases\CaseHandler;

final class Logout implements CaseHandler
{
    /**
     * @return void
     */
    public function handle(): void
    {
        Auth::logout();
    }
}
