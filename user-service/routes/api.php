<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

// Endpoint publik untuk mengecek data user berdasarkan ID
Route::get('/users/{id}', function ($id) {
    // Mengambil data id, name, dan email dari table 'users'
    $user = DB::table('users')->where('id', $id)->first(['id', 'name', 'email']);

    // Jika user tidak ada di database, kirim respon error 404
    if (!$user) {
        return response()->json([
            'message' => 'User tidak ditemukan di database db_ecom_user'
        ], 404);
    }

    // Jika user ada, kembalikan data berformat JSON
    return response()->json($user);
});
