<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Berhasil mengambil data categories',
            'status' => 200,
            'data' => [
                ['id' => 1, 'name' => 'Elektronik'],
                ['id' => 2, 'name' => 'Aksesoris Komputer'],
            ]
        ], 200);
    }

    public function store(Request $request) {}
    public function show(string $id) {}
    public function update(Request $request, string $id) {}

    public function destroy(string $id)
    {
        return response()->json([
            'message' => 'Kategori dengan ID ' . $id . ' berhasil dihapus oleh Admin.',
            'status' => 200
        ], 200);
    }
}