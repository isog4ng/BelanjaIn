<?php declare(strict_types=1);

namespace App\GraphQL\Mutations;

use Illuminate\Support\Facades\Http;

final readonly class OrderMutations
{
    public function create($root, array $args)
    {
        $response = Http::post('http://order-service:8003/api/order', $args['input']);

        if ($response->successful()) {
            // Order API mengembalikan data order
            return $response->json('data') ?? $response->json();
        }
        throw new \Exception('Gagal membuat order: ' . $response->body());
    }

    public function update($root, array $args)
    {
        $id = $args['input']['id'];

        $response = Http::put("http://order-service:8003/api/order/status/{$id}", [
            'status_pesanan' => $args['input']['status_pesanan']
        ]);

        if ($response->successful()) {
            $order = Http::get("http://order-service:8003/api/order/{$id}")->json('data');
            return $order;
        }
        throw new \Exception('Gagal mengupdate order: ' . $response->body());
    }
}
