<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ItemController extends Controller
{
    // Skenario C: Menampilkan data items (Gunakan Bearer Token di Postman)
    public function index()
    {
        return response()->json([
            'message' => 'Berhasil mengambil data items',
            'status' => 200,
            'data' => [
                ['id' => 1, 'name' => 'Laptop Asus Rog', 'qty' => 10, 'price' => 15000000],
                ['id' => 2, 'name' => 'Mouse Logitech G Pro1', 'qty' => 25, 'price' => 1200000],
                ['id' => 3, 'name' => 'Keyboard Mechanical', 'qty' => 15, 'price' => 850000],
            ]
        ], 200);
    }

    public function store(Request $request) {}
    public function show(string $id) {}
    public function update(Request $request, string $id) {}

    // Skenario D & E: Menghapus data (Hanya bisa diakses jika role = admin)
    public function destroy(string $id)
    {
        return response()->json([
            'message' => 'Item dengan ID ' . $id . ' berhasil dihapus oleh Admin.',
            'status' => 200
        ], 200);
    }
} 