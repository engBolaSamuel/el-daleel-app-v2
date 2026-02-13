<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Geography Repositories
use Modules\Geography\Repositories\ProvinceRepositoryInterface;
use Modules\Geography\Repositories\ProvinceRepository;
use Modules\Geography\Repositories\AreaRepositoryInterface;
use Modules\Geography\Repositories\AreaRepository;
use Modules\Geography\Repositories\CenterRepositoryInterface;
use Modules\Geography\Repositories\CenterRepository;
use Modules\Geography\Repositories\StreetRepositoryInterface;
use Modules\Geography\Repositories\StreetRepository;

// Catalog Repositories
use Modules\Catalog\Repositories\CategoryRepositoryInterface;
use Modules\Catalog\Repositories\CategoryRepository;
use Modules\Catalog\Repositories\SubCategoryRepositoryInterface;
use Modules\Catalog\Repositories\SubCategoryRepository;
use Modules\Catalog\Repositories\MerchantRepositoryInterface;
use Modules\Catalog\Repositories\MerchantRepository;
use Modules\Catalog\Repositories\ProductRepositoryInterface;
use Modules\Catalog\Repositories\ProductRepository;

// Sales Repositories
use Modules\Sales\Repositories\OrderRepositoryInterface;
use Modules\Sales\Repositories\OrderRepository;
use Modules\Sales\Repositories\OrderItemRepositoryInterface;
use Modules\Sales\Repositories\OrderItemRepository;
use Modules\Sales\Repositories\TransactionRepositoryInterface;
use Modules\Sales\Repositories\TransactionRepository;

// Recruitment Repositories
use Modules\Recruitment\Repositories\JobRepositoryInterface;
use Modules\Recruitment\Repositories\JobRepository;
use Modules\Recruitment\Repositories\JobApplicationRepositoryInterface;
use Modules\Recruitment\Repositories\JobApplicationRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register repository bindings.
     */
    public function register(): void
    {
        // Geography Module
        $this->app->bind(ProvinceRepositoryInterface::class, ProvinceRepository::class);
        $this->app->bind(AreaRepositoryInterface::class, AreaRepository::class);
        $this->app->bind(CenterRepositoryInterface::class, CenterRepository::class);
        $this->app->bind(StreetRepositoryInterface::class, StreetRepository::class);

        // Catalog Module
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(SubCategoryRepositoryInterface::class, SubCategoryRepository::class);
        $this->app->bind(MerchantRepositoryInterface::class, MerchantRepository::class);
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);

        // Sales Module
        $this->app->bind(OrderRepositoryInterface::class, OrderRepository::class);
        $this->app->bind(OrderItemRepositoryInterface::class, OrderItemRepository::class);
        $this->app->bind(TransactionRepositoryInterface::class, TransactionRepository::class);

        // Recruitment Module
        $this->app->bind(JobRepositoryInterface::class, JobRepository::class);
        $this->app->bind(JobApplicationRepositoryInterface::class, JobApplicationRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
