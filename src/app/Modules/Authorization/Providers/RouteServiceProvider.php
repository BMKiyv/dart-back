<?php

namespace App\Modules\Authorization\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * This namespace is applied to your controller routes.
     *
     * In addition, it is set as the URL generator's root namespace.
     *
     * @var string
     */
    protected $namespace = 'App\Modules\Authorization\Http\Controllers';

    /**
     * Define the routes for the module.
     *
     * @return void
     */
    public function map()
    {
        $this->mapApiRoutes();
    }

    /**
     * Define the "api" routes for the module.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapApiRoutes()
    {
        Route::group(
            [
                'middleware' => 'api',
                'namespace' => $this->namespace,
                'prefix' => 'api/v'.config('rest-api.version.current').'/authorization',
            ],
            function ($router) {
                require module_path('authorization', 'Routes/api.php', 'app');
            }
        );
    }
}
