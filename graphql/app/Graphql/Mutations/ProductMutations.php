<?php declare(strict_types=1);

namespace App\GraphQL\Mutations;

use Illuminate\Support\Facades\Http;

final readonly class ProductMutations
{
    public function create($root, array $args)
    {
        $response = Http::post('http://product-service:8002/api/products', $args['input']);

        if ($response->successful()) {
            return $response->json();
        }
        throw new \Exception('Gagal membuat produk: ' . $response->body());
    }

    public function update($root, array $args)
    {
        $id = $args['input']['id'];
        $data = array_filter([
            'name'  => $args['input']['name'] ?? null,
            'price' => $args['input']['price'] ?? null,
            'stock' => $args['input']['stock'] ?? null,
        ]);

        $response = Http::put("http://product-service:8002/api/products/{$id}", $data);

        if ($response->successful()) {
            return $response->json();
        }
        throw new \Exception('Gagal mengupdate produk: ' . $response->body());
    }

    public function delete($root, array $args)
    {
        // Ambil data produk dulu sebelum dihapus
        $productResponse = Http::get("http://product-service:8002/api/products/{$args['id']}");
        $product = $productResponse->json();

        $response = Http::delete("http://product-service:8002/api/products/{$args['id']}");

        if ($response->successful()) {
            return $product;
        }
        throw new \Exception('Gagal menghapus produk: ' . $response->body());
    }
}
