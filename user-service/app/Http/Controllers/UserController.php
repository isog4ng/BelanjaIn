<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $users = DB::table('users')->get(['id', 'name', 'email']);
        return response()->json($users);
    }

    public function show($id)
    {
        $user = DB::table('users')->where('id', $id)->first(['id', 'name', 'email']);

        if (!$user) {
            return response()->json([
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        return response()->json($user);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
        ]);
        
        $userId = DB::table('users')->insertGetId([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $newUser = DB::table('users')->where('id', $userId)->first(['id', 'name', 'email']);

        return response()->json([
            'message' => 'User berhasil ditambahkan',
            'user' => $newUser
        ], 201);
    }
}
