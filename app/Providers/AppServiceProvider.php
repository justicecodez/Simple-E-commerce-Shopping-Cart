<?php

namespace App\Providers;

use App\Models\Cart\CartItem;
use App\Models\Product\Product;
use App\Observers\Product\ProductObserver;
use App\Policies\CartItemPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);
        Gate::policies(CartItem::class, CartItemPolicy::class);
        Product::observe(ProductObserver::class);
    }
}
