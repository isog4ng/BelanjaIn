<?php declare(strict_types=1);

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\Http;

final readonly class OrderQueries
{
    public function all($root, array $args)
    {
        $response = Http::get('http://order-service:8003/api/order');

        if ($response->successful()) {
            // Karena Order API Anda mengembalikan 'data' => [...]
            return $response->json('data') ?? [];
        }
        return [];
    }

    public function find($root, array $args)
    {
        $response = Http::get('http://order-service:8003/api/order/' . $args['id']);

        if ($response->successful()) {
            return $response->json('data') ?? null;
        }
        return null;
    }
}
