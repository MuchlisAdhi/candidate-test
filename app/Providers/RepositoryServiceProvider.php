<?php

namespace App\Providers;

use App\Repositories\Contracts\LayerRepositoryInterface;
use App\Repositories\Contracts\LayupRepositoryInterface;
use App\Repositories\Contracts\SupplierRepositoryInterface;
use App\Repositories\EloquentLayerRepository;
use App\Repositories\EloquentLayupRepository;
use App\Repositories\EloquentSupplierRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(SupplierRepositoryInterface::class, EloquentSupplierRepository::class);
        $this->app->bind(LayupRepositoryInterface::class, EloquentLayupRepository::class);
        $this->app->bind(LayerRepositoryInterface::class, EloquentLayerRepository::class);
    }
}
