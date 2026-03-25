<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\OrderRepository\{OrderRepositoryInterface,OrderRepository};
use App\Repositories\InventoryRepository\{InventoryRepositoryInterface,InventoryRepository};
use App\Repositories\MovementsRepository\{MovementsRepositoryInterface,MovementsRepository};

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
      $this->app->bind(
        OrderRepositoryInterface::class,
        OrderRepository::class
      );
      $this->app->bind(
        InventoryRepositoryInterface::class,
        InventoryRepository::class
      );
      $this->app->bind(
        MovementsRepositoryInterface::class,
        MovementsRepository::class
      );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
