<?php

namespace App\Providers;

use App\Repositories\Impl\ItemRepositoryImpl;
use App\Repositories\ItemRepository;
use App\Services\Impl\ItemServiceImpl;
use App\Services\ItemService;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;
use Override;

class ItemServiceProvider extends ServiceProvider implements DeferrableProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(ItemService::class, ItemServiceImpl::class);
        $this->app->singleton(ItemRepository::class, ItemRepositoryImpl::class);
    }

    #[Override]
    public function provides(): array
    {
        return [
            ItemService::class,
            ItemRepository::class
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
