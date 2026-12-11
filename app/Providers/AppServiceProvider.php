<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureRateLimiters();
        $this->configureHttps();
    }

    /**
     * Named rate limiters used by `throttle:<name>` middleware.
     *
     * The throttle middleware checks `RateLimiter::for($name)` and applies
     * whatever Limit instances you return. Returning an array means *all*
     * limits are enforced (the request fails if ANY of them trips).
     */
    protected function configureRateLimiters(): void
    {
        /**
         * Login: tight, per (email + IP). Prevents brute-forcing a single
         * account while letting a shared office IP log in multiple users.
         * IP backstop catches distributed attacks.
         */
        RateLimiter::for('login', function (Request $request) {
            $email = strtolower((string) $request->input('email'));

            return [
                Limit::perMinute(5)->by($email . '|' . $request->ip()),
                Limit::perMinute(20)->by($request->ip()),
            ];
        });

        /**
         * Registration: even tighter, since signup creates DB rows and sends
         * welcome emails. Per-IP only — one signup per minute, 10 per hour.
         */
        RateLimiter::for('register', function (Request $request) {
            return [
                Limit::perMinute(3)->by($request->ip()),
                Limit::perHour(10)->by($request->ip()),
            ];
        });

        /**
         * Password reset request: cheap to abuse, expensive to serve.
         * 3 per minute, 5 per day per email.
         */
        RateLimiter::for('password-reset', function (Request $request) {
            $email = strtolower((string) $request->input('email'));

            return [
                Limit::perMinute(3)->by($email . '|' . $request->ip()),
                Limit::perDay(5)->by($email . '|' . $request->ip()),
            ];
        });

        /**
         * Public slot lookup: called every time the booking form changes.
         * 30/min per IP is generous for real users, hard for scrapers.
         */
        RateLimiter::for('slots', function (Request $request) {
            return [
                Limit::perMinute(30)->by($request->ip()),
                Limit::perHour(300)->by($request->ip()),
            ];
        });

        /**
         * Appointment booking: guests can create rows without auth, so
         * limit aggressively. 5/min per IP, 3/day per phone number.
         */
        RateLimiter::for('book', function (Request $request) {
            $phone = (string) $request->input('customer_phone');

            return [
                Limit::perMinute(5)->by($request->ip()),
                Limit::perDay(3)->by($phone . '|' . $request->ip()),
            ];
        });

        /**
         * Generic API limiter (used by Sanctum / api.php by default).
         * Kept here so `throttle:api` still works after customization.
         */
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by(
                $request->user()?->id ?: $request->ip()
            );
        });
    }

    /**
     * Force HTTPS in production. Prevents accidental insecure links in emails,
     * signed URLs, and asset URLs.
     */
    protected function configureHttps(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}