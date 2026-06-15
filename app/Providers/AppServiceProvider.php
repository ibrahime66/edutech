<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Fix pour les anciennes versions MySQL (clés trop longues)
        Schema::defaultStringLength(191);

        // Configurer Carbon pour utiliser le français
        Carbon::setLocale('fr');
        setlocale(LC_TIME, 'fr_FR.UTF-8', 'fr_FR', 'fra');

        // Vue de pagination custom (design EduTech)
        Paginator::defaultView('vendor.pagination.tailwind');

        // Rate limiters
        $this->configureRateLimiting();
    }

    protected function configureRateLimiting(): void
    {
        // Inscription aux cours : 10 req/min par utilisateur
        RateLimiter::for('enrollment', function (Request $request) {
            return Limit::perMinute(10)
                ->by($request->user()?->id ?: $request->ip())
                ->response(function () {
                    return back()->with('error', 'Trop de tentatives d\'inscription. Veuillez patienter une minute.');
                });
        });

        // Soumission de quiz : 5 req/min par utilisateur
        RateLimiter::for('quiz-submit', function (Request $request) {
            return Limit::perMinute(5)
                ->by($request->user()?->id ?: $request->ip())
                ->response(function () {
                    return back()->with('error', 'Trop de soumissions. Veuillez patienter une minute.');
                });
        });

        // Génération de certificat : 3 req/min par utilisateur
        RateLimiter::for('certificate', function (Request $request) {
            return Limit::perMinute(3)
                ->by($request->user()?->id ?: $request->ip())
                ->response(function () {
                    return back()->with('error', 'Trop de demandes de certificat. Veuillez patienter une minute.');
                });
        });

        // AI Chat : 30 messages/min par utilisateur
        RateLimiter::for('ai-chat', function (Request $request) {
            return Limit::perMinute(30)
                ->by($request->user()?->id ?: $request->ip())
                ->response(function () {
                    return response()->json([
                        'error' => 'Trop de messages. Réessayez dans quelques secondes.',
                    ], 429);
                });
        });
    }
}
