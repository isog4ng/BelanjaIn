<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

Route::post('/checkout', function (Request $request) {
    // 1. Siapa yang beli, barang apa, dan berapa jumlahnya)
    $userId    = $request->input('user_id');
    $productId = $request->input('product_id');
    $jumlahBeli = $request->input('jumlah_beli');

    // 2. Validasi User
    $responseUser = Http::get("http://127.0.0.1:8001/api/users/{$userId}");
    if ($responseUser->failed()) {
        return response()->json(['message' => 'Gagal checkout: User tidak valid atau tidak ditemukan!'], 404);
    }
    $dataUser = $responseUser->json(); 

    // 3. validasi barang dan harganya
    $responseProduct = Http::get("http://127.0.0.1:8002/api/products/{$productId}");
    if ($responseProduct->failed()) {
        return response()->json(['message' => 'Gagal checkout: Produk tidak ditemukan di gudang sebelah!'], 404);
    }
    $dataProduct = $responseProduct->json();

    // 4. Cek stok produk
    if ($dataProduct['stok'] < $jumlahBeli) {
        return response()->json(['message' => 'Gagal checkout: Stok tidak mencukupi!'], 400);
    }

    // 5. Hitung total harga berdasarkan harga asli dari product-service
    $totalHarga = $dataProduct['harga'] * $jumlahBeli;

    DB::table('orders')->insert([
        'user_id' => $userId,
        'product_id' => $productId,
        'jumlah_beli' => $jumlahBeli,
        'total_harga' => $totalHarga,
        'status_pembayaran' => 'PENDING',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Dispatch job to RabbitMQ so product-service can reduce stock
    \App\Jobs\ReduceProductStockJob::dispatch($productId, $jumlahBeli);

    return response()->json([
        'status' => 'Success',
        'message' => 'Pesanan berhasil dibuat (Inter-Service RESTful sukses)!',
        'detail_pesanan' => [
            'pembeli' => $dataUser['name'],
            'barang' => $dataProduct['nama_produk'],
            'jumlah' => $jumlahBeli,
            'total_yang_harus_dibayar' => $totalHarga,
            'status' => 'PENDING'
        ]
    ], 201);
});
