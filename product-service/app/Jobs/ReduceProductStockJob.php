<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class ReduceProductStockJob implements ShouldQueue
{
    use Queueable;

    public $productId;
    public $quantity;

    public function __construct($productId, $quantity)
    {
        $this->productId = $productId;
        $this->quantity = $quantity;
    }
    public function handle(): void
    {
        // produk berdasarkan ID
        $product = DB::table('products')->where('id', $this->productId)->first();

        // Jika produk ada dan stoknya cukup, kurangi stoknya
        if ($product && $product->stock >= $this->quantity) {
            DB::table('products')
                ->where('id', $this->productId)
                ->decrement('stock', $this->quantity);
        }
    }
}
