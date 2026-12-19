<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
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
        Paginator::useBootstrapFive();

        RateLimiter::for('contact', function (Request $request) {
            $tooMany = function (Request $request, array $headers) {
                return redirect()
                    ->route('contact.create')
                    ->with('error', __('pages.contact.throttled'))
                    ->withHeaders($headers);
            };

            return [
                Limit::perMinute(3)->by('contact-minute:'.$request->ip())->response($tooMany),
                Limit::perHour(8)->by('contact-hour:'.$request->ip())->response($tooMany),
            ];
        });

        RateLimiter::for('verification', function (Request $request) {
            $key = 'verify:'.($request->user()?->id ?: $request->ip());

            return Limit::perMinute(3)->by($key)->response(function (Request $request, array $headers) {
                return redirect()
                    ->back()
                    ->with('status', 'verification-throttled')
                    ->withHeaders($headers);
            });
        });
    }
}
