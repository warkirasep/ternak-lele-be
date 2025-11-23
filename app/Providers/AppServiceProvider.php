<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\PakanLogRepositoryInterface;
use App\Repositories\PakanLogRepository;
use App\Repositories\KolamRepositoryInterface;
use App\Repositories\KolamRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind repository interfaces to their implementations
        $this->app->bind(PakanLogRepositoryInterface::class, PakanLogRepository::class);
        $this->app->bind(KolamRepositoryInterface::class, KolamRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
