<?php

namespace App\GraphQL\Mutations;

use Illuminate\Support\Facades\Http;

class ReviewMutations
{
    public function create($_, array $args)
    {
        $response = Http::post('http://review-service:8004/api/reviews', $args['input']);
        return $response->json()['data'] ?? null;
    }

    public function update($_, array $args)
    {
        $id = $args['input']['id'];
        $response = Http::put("http://review-service:8004/api/reviews/{$id}", $args['input']);
        return $response->json()['data'] ?? null;
    }

    public function delete($_, array $args)
    {
        $id = $args['id'];
        $getReview = Http::get("http://review-service:8004/api/reviews/{$id}");
        $data = $getReview->json()['data'] ?? null;

        Http::delete("http://review-service:8004/api/reviews/{$id}");

        return $data;
    }
}
