<?php

namespace App\GraphQL\Mutations;

use App\Models\User;

class UserMutations
{
    /**
     * Membuat user baru.
     */
    public function create($rootValue, array $args): User
    {
        $input = $args['input'];

        $user = User::create([
            'name'     => $input['name'],
            'email'    => $input['email'],
            'password' => bcrypt($input['password']),
        ]);

        return $user;
    }

    /**
     * Update data user berdasarkan ID.
     */
    public function update($rootValue, array $args): ?User
    {
        $input = $args['input'];

        $user = User::find($input['id']);

        if (!$user) {
            throw new \Exception('User tidak ada.');
        }

        if (isset($input['name']))     $user->name     = $input['name'];
        if (isset($input['email']))    $user->email    = $input['email'];
        if (isset($input['password'])) $user->password = bcrypt($input['password']);

        $user->save();

        return $user;
    }

    /**
     * Menghapus user berdasarkan ID.
     */
    public function delete($rootValue, array $args): ?User
    {
        $user = User::find($args['id']);

        if (!$user) {
            throw new \Exception('User tidak ditemukan.');
        }

        $user->delete();

        return $user;
    }
}
