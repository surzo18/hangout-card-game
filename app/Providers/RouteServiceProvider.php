<?php

namespace App\Providers;

use App\Support\Enums\OrderStatus;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

/**
 * Class RouteServiceProvider
 *
 * Registers application routes and configures route model bindings, rate limiters, etc.
 */
class RouteServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * This includes route bindings, rate limiters, and route group registration.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->configureRateLimiting();
        $this->registerEnumBindings();
        $this->registerRoutes();
    }

    /**
     * Register custom route bindings.
     *
     * Binds route parameter `status` to OrderStatus enum.
     *
     * Example:
     * GET /orders/{status}
     * → will resolve to OrderStatus::SHIPPED or abort(404) if invalid
     *
     * @return void
     */
    protected function registerEnumBindings(): void
    {
        Route::bind('order_status', fn (string $value) => OrderStatus::tryFrom($value) ?? abort(404));
    }

    /**
     * Register all route files and groups.
     *
     * Defines how and where routes are loaded based on middleware and prefix.
     *
     * @return void
     */
    protected function registerRoutes(): void
    {
        $this->routes(function () {
            Route::prefix('api')
                ->middleware('api')
                ->group(base_path('routes/api.php'));

            Route::middleware(['web', 'throttle:global'])
            ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure named rate limiters for the application.
     *
     * - `subscribe`: 50 requests/day per IP
     * - `login`: 3 requests/minute per email+IP combo
     * - `api`: 15 requests/minute per user or IP
     *
     * @return void
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('global', function (Request $request) {
            return Limit::perMinute(60)->by($request->ip());
        });

        RateLimiter::for('subscribe', function (Request $request) {
            return Limit::perDay(50)->by($request->ip());
        });

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(3)->by("login:{$request->email}|{$request->ip()}");
        });

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(15)->by(optional($request->user())->id ?: $request->ip());
        });
    }
}
