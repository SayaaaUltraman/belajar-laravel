<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\BaseController;
use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoryController extends BaseController
{
    public function index()
    {
        $categories = Category::all();
        return $this->success($categories, 'Berhasil mengambil data categories');
    }

    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create($request->validated());
        return $this->success($category, 'Kategori berhasil ditambahkan', 201);
    }

    public function show(string $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return $this->error('Kategori tidak ditemukan', 404);
        }

        return $this->success($category, 'Berhasil mengambil detail kategori');
    }

    public function update(UpdateCategoryRequest $request, string $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return $this->error('Kategori tidak ditemukan', 404);
        }

        $category->update($request->validated());
        return $this->success($category, 'Kategori berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return $this->error('Kategori tidak ditemukan', 404);
        }

        $category->delete();
        return $this->success(null, 'Kategori berhasil dihapus');
    }
}