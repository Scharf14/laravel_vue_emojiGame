<?php

namespace App\Providers;

use App\Http\Interfaces\CreateTokenInterface;
use App\Http\Interfaces\KinopoiskApiServiceInterface;
use App\Services\KinopoiskApiService;
use App\Services\TokenServices\UuidTokenService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(KinopoiskApiServiceInterface::class, KinopoiskApiService::class);
        $this->app->bind(CreateTokenInterface::class, UuidTokenService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
//        JsonResource::withoutWrapping();
    }
}
