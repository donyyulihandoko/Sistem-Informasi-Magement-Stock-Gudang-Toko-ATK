<?php

namespace App\Providers;

use App\Repositories\Impl\StockMovementRepositoryImpl;
use App\Repositories\StockMovementRepository;
use App\Services\Impl\StockMovementServiceImpl;
use App\Services\StockMovementService;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;
use Override;

class StockMovementServiceProvider extends ServiceProvider implements DeferrableProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(StockMovementService::class, StockMovementServiceImpl::class);
        $this->app->singleton(StockMovementRepository::class, StockMovementRepositoryImpl::class);
    }

    #[Override]
    public function provides(): array
    {
        return [
            StockMovementService::class,
            StockMovementRepository::class
        ];
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
