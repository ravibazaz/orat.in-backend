<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * This is used by Laravel authentication to redirect users after login.
     *
     * @var string
     */
    public const HOME = '/home';

    public function map()
    {
        $this->mapApiRoutes();
        $this->mapWebRoutes();
        $this->mapAdminRoutes();
        $this->mapVendorRoutes();
    }

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        // Define route model bindings, pattern filters, etc.
        // Example: Route::model('user', \App\Models\User::class);
    }

    protected function mapWebRoutes()
    {
        Route::middleware('web')
            ->group(base_path('routes/web.php'));
    }

    protected function mapApiRoutes()
    {
        Route::prefix('api')
            ->middleware('api')
            ->group(base_path('routes/api.php'));
    }

    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            // Increase limit for all frontend web APIs (api/web/*) which are
            // called frequently by the Next.js/React app, while keeping the
            // default limit for other API routes.

            if ($request->is('api/web/*')) {
                // Very high limit for web-facing endpoints to avoid 429
                // during normal browsing/hover interactions.
                return Limit::perMinute(600)->by(optional($request->user())->id ?: $request->ip());
            }

            // Default limit for other APIs
            return Limit::perMinute(60)->by(optional($request->user())->id ?: $request->ip());
        });
    }

    public function mapAdminRoutes()
    {
        Route::middleware('web')
            ->group(base_path('routes/admin.php'));
    }
    public function mapVendorRoutes()
    {
        Route::middleware('web')
            ->group(base_path('routes/vendor.php'));
    }
}
