<?php

namespace App\Jobs\Stock;

use App\Mail\Stock\LowStockMail;
use App\Models\Product\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class LowStockAlertJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    protected Product $product;

    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->product->stock_quantity <= 4) {
            Mail::to(env('ADMIN_EMAIL'))->send(new LowStockMail($this->product));
        }
    }
}
