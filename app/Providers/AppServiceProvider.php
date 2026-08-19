<?php

namespace App\Providers;

use App\Services\MenuService;
use Illuminate\Support\Facades\View;

use Illuminate\Support\ServiceProvider;

use App\Services\Fipe\ExternalFipeProvider;
use App\Services\Fipe\FipeProviderInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            FipeProviderInterface::class,
            ExternalFipeProvider::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            if (auth()->check()) {
                $view->with('menuPermissions', app(MenuService::class)->getMenu());
            }
        });
    }
}
