<?php

namespace App\Jobs\Report;

use App\Mail\Report\DailySalesReportMail;
use App\Models\Cart\CartItem;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class DailySalesReportJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $sold = CartItem::with('product')
            ->whereDate('updated_at', today())
            ->where('quantity', '>', 0)
            ->get()
            ->groupBy('product_id')
            ->map(fn($rows) => [
                'product' => $rows->first()->product->name,
                'qty'     => $rows->sum('quantity'),
                'revenue' => $rows->sum(fn($i) => $i->quantity * $i->product->price),
            ]);

        Mail::to(env('ADMIN_EMAIL'))
            ->send(new DailySalesReportMail($sold));
    }
}
