<?php

namespace App\Providers;

use App\Models\User;
use App\Observers\UserObserver;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // نام روزها و ماه‌ها در تاریخ‌ها فارسی باشد
        \Carbon\Carbon::setLocale('fa');

        RateLimiter::for('api', function (Request $request) {
          
            if ($request->isMethod('OPTIONS')) {
                return Limit::none();
            }

            return Limit::perMinute(60)->by(
                $request->user()?->id ?: $request->ip()
            );
        }); 

        RateLimiter::for('otp-verify', function (Request $request) {
            if ($request->isMethod('OPTIONS')) {
                return Limit::none();
            }
            $key = ($request->input('mobile') ?: 'unknown') . '|' . $request->ip();
            return Limit::perMinute(5)->by($key);
        });

        RateLimiter::for('auth-refresh', function (Request $request) {
            if ($request->isMethod('OPTIONS')) {
                return Limit::none();
            }
            return Limit::perMinute(15)->by($request->ip());
        });

        User::observe(UserObserver::class);
    }
}