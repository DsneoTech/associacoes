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

    public function getYears(
        string $fipeCode,
        string $vehicleType
    ): array {
        $baseUrl = rtrim(
            config('services.fipe.url'),
            '/'
        );

        $request = Http::timeout(30)
            ->retry(2, 1000)
            ->acceptJson();

        $token = config(
            'services.fipe.token'
        );

        if ($token) {
            $request = $request->withHeaders([
                'X-Subscription-Token' => $token,
            ]);
        }

        $response = $request->get(
            "{$baseUrl}/{$vehicleType}/{$fipeCode}/years"
        );

        if (!$response->successful()) {
            throw new RuntimeException(
                'Não foi possível buscar os anos disponíveis na FIPE.'
            );
        }

        return $response->json();
    }
}
