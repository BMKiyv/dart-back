<?php

namespace App\Modules\Authorization\UseCases\Authorization\Handlers;

use Illuminate\Support\Facades\Auth;
use App\Modules\Core\UseCases\CaseHandler;

final class RefreshToken implements CaseHandler
{
    /**
     * @return string
     */
    public function handle(): string
    {
       return Auth::refresh();
    }
}
