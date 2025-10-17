<?php

namespace App\Providers;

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
    protected $namespace = 'App\Http\Controllers';
    protected $api_namespace = 'App\Http\Controllers\Api';


    /**
     * The path to the "home" route for your application.
     *
     * @var string
     */
    public const HOME = '/';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        //

        parent::boot();
    }

    /**
     * Define the routes for the application.
     *
     * @return void
     */
//    public function map()
//    {
//        $this->mapApiRoutes();
//
//        $this->mapWebRoutes();
//
//        $this->mapAdminRoutes();
//
//        $this->mapPanelRoutes();
//
//        //
//    }
//
//    /**
//     * Define the "web" routes for the application.
//     *
//     * These routes all receive session state, CSRF protection, etc.
//     *
//     * @return void
//     */
//    protected function mapWebRoutes()
//    {
//        Route::middleware('web')
//            ->namespace($this->namespace)
//            ->group(base_path('routes/web.php'));
//    }
//
//    /**
//     * Define the "api" routes for the application.
//     *
//     * These routes are typically stateless.
//     *
//     * @return void
//     */
//    protected function mapApiRoutes()
//    {
//        Route::prefix('api')
//            ->middleware('api')
//            ->namespace($this->api_namespace)
//            ->group(base_path('routes/api.php'));
//
//    }
//
//    /**
//     * Define the "admin" routes for the application.
//     *
//     * These routes are typically stateless.
//     *
//     * @return void
//     */
    protected function mapAdminRoutes()
    {
        Route::namespace($this->namespace)
            ->group(base_path('routes/admin.php'));
    }
//
//    protected function mapPanelRoutes()
//    {
//        Route::middleware('web')
//            ->namespace($this->namespace)
//            ->group(base_path('routes/panel.php'));
//    }

    public function map()
    {
        // Order matters
        $this->mapApiRoutes();
        $this->mapWebRoutes();
        $this->mapAdminRoutes(); // ✅ Safe now
        $this->mapPanelRoutes();
    }

    /**
     * Web Routes
     */
    protected function mapWebRoutes()
    {
        Route::middleware('web')
            ->namespace($this->namespace)
            ->group(base_path('routes/web.php'));
    }

    /**
     * API Routes
     */
    protected function mapApiRoutes()
    {
        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->api_namespace)
            ->group(base_path('routes/api.php'));
    }

    /**
     * Admin Routes
     */
//    protected function mapAdminRoutes()
//    {
//        // ✅ Prevent DB access during Artisan commands
//        $prefix = app()->runningInConsole()
//            ? 'admin' // fallback when no DB
//            : getAdminPanelUrlPrefix(); // uses settings table normally
//
//        Route::prefix($prefix)
//            ->middleware('web') // make sure web middleware exists here
//            ->namespace($this->namespace)
//            ->group(base_path('routes/admin.php'));
//    }

    /**
     * Panel Routes
     */
    protected function mapPanelRoutes()
    {
        Route::middleware('web')
            ->namespace($this->namespace)
            ->group(base_path('routes/panel.php'));
    }

}
