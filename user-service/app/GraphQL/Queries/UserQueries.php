<?php

namespace App\GraphQL\Queries;

use App\Models\User;

class UserQueries
{
    /**
     * Mengambil semua data user
     */
    public function all($rootValue, array $args): \Illuminate\Database\Eloquent\Collection
    {
        return User::all();
    }

    /**
     * Mengambil satu data user berdasarkan ID.
     */
    public function find($rootValue, array $args): ?User
    {
        return User::find($args['id']);
    }
}
