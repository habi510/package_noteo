<?php

namespace Vendor\MtnMomoBenin;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Vendor\MtnMomoBenin\Console\Commands\CheckPendingTransactionsCommand;
use Vendor\MtnMomoBenin\Services\MtnMomoService;
use Vendor\MtnMomoBenin\Services\PaymentLinkService;
use Vendor\MtnMomoBenin\Services\TokenService;

class MtnMomoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Merger la configuration
        $this->mergeConfigFrom(
            __DIR__ . '/../config/mtn_momo.php',
            'mtn_momo'
        );

        // Enregistrer les singletons
        $this->app->singleton(TokenService::class, function ($app) {
            return new TokenService();
        });

        $this->app->singleton(MtnMomoService::class, function ($app) {
            return new MtnMomoService($app->make(TokenService::class));
        });

        $this->app->singleton(PaymentLinkService::class, function ($app) {
            return new PaymentLinkService();
        });

        // Alias pour la Facade
        $this->app->alias(MtnMomoService::class, 'mtn-momo');
    }

    public function boot(): void
    {
        // Publier les assets
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/mtn_momo.php' => config_path('mtn_momo.php'),
            ], 'mtn-momo-config');

            $this->publishes([
                __DIR__ . '/../database/migrations' => database_path('migrations'),
            ], 'mtn-momo-migrations');

            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/mtn-momo'),
            ], 'mtn-momo-views');

            // Enregistrer la commande artisan
            $this->commands([
                CheckPendingTransactionsCommand::class,
            ]);
        }

        // Charger les migrations
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        // Charger les vues
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'mtn-momo');

        // Charger les routes
        $this->loadRoutes();
    }

    private function loadRoutes(): void
    {
        // Routes publiques
        Route::middleware('web')->group(function () {
            $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        });

        // Routes admin
        $prefix     = config('mtn_momo.dashboard_prefix', 'mtn-admin');
        $middleware = config('mtn_momo.dashboard_middleware', ['web', 'auth']);

        Route::prefix($prefix)
            ->middleware($middleware)
            ->group(function () {
                $this->loadRoutesFrom(__DIR__ . '/../routes/admin.php');
            });
    }
}
