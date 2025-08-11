<?php

namespace App\Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

final class LocalizationMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $acceptLanguageHeader = $request->header('Accept-Language');

        if(! is_null($acceptLanguageHeader)) {
            App::setLocale($acceptLanguageHeader);
        }

        return $next($request);
    }
}
