<?php

namespace App\Providers;

use App\Models\V1\Post;
use Illuminate\Http\Request;
use App\Observers\V1\PostObserver;
use Illuminate\Support\Facades\Cache;
use App\Repositories\V1\AuthRepository;
use App\Repositories\V1\UserRepository;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use App\Services\V1\FileUpload\ImageService;
use App\Interfaces\V1\UserRepositoryInterface;
use App\Interfaces\V1\AuthRepositoryInterface;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind('Image', function ($app) {
            return new ImageService();
        });

        $this->app->bind(AuthRepositoryInterface::class,AuthRepository::class);
        $this->app->bind(UserRepositoryInterface::class,UserRepository::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Post::observe(PostObserver::class);
        $this->configureRateLimiting();
    }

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
}
