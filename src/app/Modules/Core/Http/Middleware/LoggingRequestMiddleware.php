<?php

namespace App\Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Modules\Core\LoggerOfRequest\LoggerOfRequest;

final class LoggingRequestMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        return $next($request);
    }

    public function terminate(Request $request, JsonResponse $response): void
    {
        (new LoggerOfRequest($request, $response))->write();
    }
}
