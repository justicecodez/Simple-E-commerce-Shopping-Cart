<?php

namespace App\Observers\Product;

use App\Jobs\Stock\LowStockAlertJob;
use App\Models\Product\Product;

class ProductObserver
{
    /**
     * Handle the Product "updated" event.
     */
    public function updated(Product $product): void
    {
        if ($product->isDirty('stock_quantity') && $product->stock_quantity <= 4 && $product->stock_quantity < $product->getOriginal('stock_quantity')) {
            LowStockAlertJob::dispatch($product);
        }
    }
}
