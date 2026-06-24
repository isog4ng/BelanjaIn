<?php

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\Http;

class ReviewQueries
{
    public function all($_, array $args)
    {
        $response = Http::get('http://review-service:8004/api/reviews');
        return $response->json()['data'] ?? [];
    }

    public function find($_, array $args)
    {
        $response = Http::get('http://review-service:8004/api/reviews/' . $args['id']);
        return $response->json()['data'] ?? null;
    }
}
