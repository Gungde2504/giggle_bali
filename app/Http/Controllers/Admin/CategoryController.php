<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Menu\StoreCategoryRequest;
use App\Http\Requests\Menu\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;

/**
 * FR-06: kelola kategori menu (type=product). Kategori bahan baku
 * (type=ingredient) ditangani di modul Master Bahan Baku, bukan di sini.
 */
class CategoryController extends Controller
{
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        Category::create($request->validated() + ['type' => 'product']);

        return redirect()->route('admin.menu.index')->with('status', 'Kategori berhasil ditambahkan.');
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        abort_unless($category->type === 'product', 404);

        $category->update($request->validated());

        return redirect()->route('admin.menu.index')->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        abort_unless($category->type === 'product', 404);

        if ($category->products()->exists()) {
            return redirect()->route('admin.menu.index')->with('error', 'Kategori masih dipakai oleh menu, tidak bisa dihapus.');
        }

        $category->delete();

        return redirect()->route('admin.menu.index')->with('status', 'Kategori berhasil dihapus.');
    }
}
