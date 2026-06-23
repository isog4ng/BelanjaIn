<?php declare(strict_types=1);

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\Http;

final readonly class ProductQueries
{
    public function all($root, array $args)
    {
        $response = Http::get('http://product-service:8002/api/products');

        if ($response->successful()) {
            return $response->json();
        }
        return [];
    }

    public function find($root, array $args)
    {
        $response = Http::get('http://product-service:8002/api/products/' . $args['id']);

        if ($response->successful()) {
            return $response->json();
        }
        return null;
    }
}
