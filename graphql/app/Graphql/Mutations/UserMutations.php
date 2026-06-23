<?php declare(strict_types=1);

namespace App\GraphQL\Mutations;

use Illuminate\Support\Facades\Http;

final readonly class UserMutations
{
    public function create($root, array $args)
    {
        $response = Http::post('http://user-service:8001/api/users', $args['input']);

        if ($response->successful()) {
            return $response->json('user');
        }

        throw new \Exception('Gagal membuat user: ' . $response->body());
    }

    public function update($root, array $args)
    {
        $id = $args['input']['id'];
        $data = array_filter([
            'name'     => $args['input']['name'] ?? null,
            'email'    => $args['input']['email'] ?? null,
            'password' => $args['input']['password'] ?? null,
        ]);

        $response = Http::put("http://user-service:8001/api/users/{$id}", $data);

        if ($response->successful()) {
            return $response->json('user') ?? $response->json();
        }

        throw new \Exception('Gagal mengupdate user: ' . $response->body());
    }

    public function delete($root, array $args)
    {
        // Ambil data user dulu sebelum dihapus
        $user = Http::get("http://user-service:8001/api/users/{$args['id']}")->json();

        $response = Http::delete("http://user-service:8001/api/users/{$args['id']}");

        if ($response->successful()) {
            return $user;
        }

        throw new \Exception('Gagal menghapus user: ' . $response->body());
    }
}
