<?php

namespace App\Providers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;

class RouteServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        
    }
    /**
     * Configure API rate limiters
     */
    protected function configureRateLimiting()
    {
        /*
        |--------------------------------------------------------------------------
        | Login Limiter
        |--------------------------------------------------------------------------
        */
        RateLimiter::for('login', function ($request) {
            $key = strtolower($request->email ?? 'guest') . '|' . $request->ip();

            if (RateLimiter::tooManyAttempts($key, 3)) {
                // block IP for one houre
                Cache::put('blocked_ip:' . $request->ip(), true, now()->addHour());
            }

            return Limit::perMinute(5)
                ->by($key)
                ->response(function () {
                    return response()->json([
                        'message' => 'Too many login attempts. Try again later.'
                    ], 429);
                });
        });

        /*
        |--------------------------------------------------------------------------
        | Register Limiter
        |--------------------------------------------------------------------------
        */
        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinute(3)->by($request->ip());
        });

        /*
        |--------------------------------------------------------------------------
        | General API Limiter
        |--------------------------------------------------------------------------
        */
        RateLimiter::for('api', function (Request $request) {

            // authenticated users
            if ($request->user()) {
                return Limit::perMinute(100)->by($request->user()->id);
            }

            // guests
            return Limit::perMinute(20)->by($request->ip());
        });
    }

    /**
     * Boot method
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
        });
    }
}
