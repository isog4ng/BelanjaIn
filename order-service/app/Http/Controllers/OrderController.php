<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = DB::table('orders')->get();

        return response()->json([
            'status' => 'Success',
            'data'   => $orders
        ], 200);
    }

    public function show($id)
    {
        $order = DB::table('orders')->where('id', $id)->first();

        if (!$order) {
            return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
        }

        return response()->json([
            'status' => 'Success',
            'data'   => $order
        ], 200);
    }

    public function store(Request $request)
    {
        $userId    = $request->input('user_id');
        $productId = $request->input('product_id');
        $jumlahBeli = $request->input('jumlah_beli');

        $userUrl = env('USER_SERVICE_URL', 'http://user-service:8001');
        $responseUser = Http::get("{$userUrl}/api/users/{$userId}");
        if ($responseUser->failed()) {
            return response()->json(['message' => 'Gagal checkout: User tidak valid atau tidak ditemukan!'], 404);
        }
        $dataUser = $responseUser->json();

        $productUrl = env('PRODUCT_SERVICE_URL', 'http://product-service:8002');
        $responseProduct = Http::get("{$productUrl}/api/products/{$productId}");
        if ($responseProduct->failed()) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }
        $dataProduct = $responseProduct->json();

        if ($dataProduct['stock'] < $jumlahBeli) {
            return response()->json(['message' => 'Stok tidak ada'], 400);
        }

        // Hitung total harga
        $totalHarga = $dataProduct['price'] * $jumlahBeli;

        DB::table('orders')->insert([
            'user_id' => $userId,
            'product_id' => $productId,
            'jumlah_beli' => $jumlahBeli,
            'total_harga' => $totalHarga,
            'status_pesanan' => 'PENDING',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        \App\Jobs\ReduceProductStockJob::dispatch($productId, $jumlahBeli);

        return response()->json([
            'status' => 'Success',
            'message' => 'Pesanan berhasil dibuat',
            'detail_pesanan' => [
                'pembeli' => $dataUser['name'],
                'barang' => $dataProduct['name'],
                'jumlah' => $jumlahBeli,
                'total_yang_harus_dibayar' => $totalHarga,
                'status' => 'PENDING'
            ]
        ], 201);
    }
        public function updateStatus(Request $request, $id)
    {
        // Validasi input status yang dikirimkan
        $request->validate([
            'status_pesanan' => 'required|string'
        ]);

        // esanan berdasarkan ID
        $order = DB::table('orders')->where('id', $id)->first();

        // pesanan tidak ditemukan
        if (!$order) {
            return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
        }

        // update status pesanan
        DB::table('orders')->where('id', $id)->update([
            'status_pesanan' => $request->input('status_pesanan'),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => 'Success',
            'message' => 'Status pesanan berhasil diperbarui',
            'data_baru' => [
                'id_pesanan' => $id,
                'status_pesanan' => $request->input('status_pesanan')
            ]
        ], 200);
    }
}
