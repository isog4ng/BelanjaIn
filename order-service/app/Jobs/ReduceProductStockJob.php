<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ReduceProductStockJob implements ShouldQueue
{
    use Queueable;

    public $productId;
    public $quantity;

    /**
     * Create a new job instance.
     */
    public function __construct($productId, $quantity)
    {
        $this->productId = $productId;
        $this->quantity = $quantity;
    }

    /**
     * Execute the job.
     * In order-service, this will never be executed by a worker.
     * It is just a DTO to serialize and send to RabbitMQ.
     */
    public function handle(): void
    {
        // Do nothing. This is handled by product-service worker.
    }
}
