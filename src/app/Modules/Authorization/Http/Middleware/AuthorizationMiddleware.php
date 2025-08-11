<?php

namespace App\Modules\Authorization\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\AuthenticationException;

final class AuthorizationMiddleware
{
    /**
     * @param  Request  $request
     * @param  Closure  $next
     * @param  string|null  $role
     * @return mixed
     *
     * @throws AuthenticationException
     */
    public function handle(Request $request, Closure $next, string $role = null)
    {
        try {
            if($role) {
               $this->checkUserIsAuthorizedWithRole($role);
            } else {
                $this->checkUserIsAuthorized();
            }
        } catch (Exception $exception)  {
            $this->unauthenticated();
        }

        return $next($request);
    }

    /**
     * @param  string  $role
     *
     * @throws AuthenticationException
     */
    private function checkUserIsAuthorizedWithRole(string $role): void
    {
        if(Auth::user()->role !== $role) {
            $this->unauthenticated();
        }
    }

    /**
     * @throws AuthenticationException
     */
    private function checkUserIsAuthorized(): void
    {
        if (!Auth::check()) {
            $this->unauthenticated();
        }
    }

    /**
     * Handle an unauthenticated user.
     *
     * @return void
     *
     * @throws AuthenticationException
     */
    protected function unauthenticated()
    {
        throw new AuthenticationException(
            'Unauthenticated.'
        );
    }
}
