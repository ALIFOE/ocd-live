<?php

namespace App\Providers;

use App\Services\Payments\PaymentManager;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PaymentManager::class);
    }

    public function boot(): void
    {
        Carbon::setLocale('fr');
        CarbonImmutable::setLocale('fr');

        // Détecte les requêtes N+1 en développement (performance sur réseau mobile).
        Model::preventLazyLoading(! $this->app->isProduction());

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        $this->configureRateLimiting();

        View::share('ocd', config('ocdlive'));
        View::share('eglise', config('eglise'));
    }

    private function configureRateLimiting(): void
    {
        $key = fn (Request $request) => $request->user()?->id ?: $request->ip();

        RateLimiter::for('api', fn (Request $r) => Limit::perMinute(120)->by($key($r)));
        RateLimiter::for('bookings', fn (Request $r) => Limit::perMinute(10)->by($key($r)));
        RateLimiter::for('events', fn (Request $r) => Limit::perMinute(120)->by($r->ip()));
        RateLimiter::for('speedtest', fn (Request $r) => Limit::perMinute(12)->by($r->ip()));
        RateLimiter::for('webhooks', fn (Request $r) => Limit::perMinute(300)->by($r->ip()));
        RateLimiter::for('contact', fn (Request $r) => Limit::perHour(10)->by($r->ip()));
        RateLimiter::for('otp', fn (Request $r) => [
            Limit::perMinute(5)->by('otp-ip:'.$r->ip()),
            Limit::perHour(10)->by('otp-mail:'.strtolower((string) $r->input('email'))),
        ]);
    }
}
