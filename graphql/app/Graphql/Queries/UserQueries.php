<?php declare(strict_types=1);

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\Http;

final readonly class UserQueries
{
    public function __invoke(null $_, array $args)
    {

    }

    public function all($root, array $args)
    {

        $response = Http::get('http://user-service:8001/api/users');

        if ($response->successful()) {
            return $response->json(); // Mengembalikan daftar users
        }

        return []; // Kembalikan array kosong jika gagal
    }

    public function find($root, array $args)
    {
        
        $response = Http::get('http://user-service:8001/api/users/' . $args['id']);

        if ($response->successful()) {
            return $response->json(); // Mengembalikan satu user
        }

        return null; // Kembalikan null jika user tidak ditemukan
    }
}
