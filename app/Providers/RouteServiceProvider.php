<?php

namespace App\Providers;

use App\Http\Middleware\EnsureMcpHost;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            Route::middleware(['throttle:mcp', EnsureMcpHost::class, SubstituteBindings::class])
                ->group(base_path('routes/mcp.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('api-public', function (Request $request) {
            return Limit::perMinute(60)->by($request->ip());
        });

        RateLimiter::for('mcp', function (Request $request) {
            $header = (string) $request->header('Authorization', '');
            $key = $header !== '' ? hash('sha256', $header) : (string) $request->ip();

            return Limit::perMinute(60)->by('mcp:'.$key);
        });

        RateLimiter::for('customer-crm-m2m', function (Request $request) {
            $parts = explode(',', (string) config('customer_crm.rate_limit', '60,1'));
            $max = max(1, (int) ($parts[0] ?? 60));

            return Limit::perMinute($max)->by('crm-m2m:'.$request->ip());
        });
    }
}
