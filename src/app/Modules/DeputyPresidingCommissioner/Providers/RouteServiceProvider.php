<?php

namespace App\Modules\DeputyPresidingCommissioner\Providers;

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
    protected $namespace = 'App\Modules\DeputyPresidingCommissioner\Http\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();
    }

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
        Route::group([
            'middleware' => ['api', 'auth:deputy_presiding_commissioner'],
            'namespace'  => $this->namespace,
            'prefix' => 'api/v'.config('rest-api.version.current').'/deputy-presiding-commissioner/',
        ], function ($router) {
            require module_path('deputy_presiding_commissioner', 'Routes/api.php', 'app');
        });
    }
}
