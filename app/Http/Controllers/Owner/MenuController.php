<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Menu\StoreMenuRequest;
use App\Http\Requests\Menu\UpdateMenuRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * FR-05 s/d FR-08: kelola menu (produk). Tidak ada hard delete - produk
 * yang sudah pernah dipakai di resep/transaksi hanya bisa dinonaktifkan.
 */
class MenuController extends Controller
{
    public function index(): View
    {
        $products = Product::with('category')->orderBy('name')->paginate(15);
        $categories = Category::where('type', 'product')->orderBy('name')->get();

        return view('owner.menu.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::where('type', 'product')->orderBy('name')->get();

        return view('owner.menu.create', compact('categories'));
    }

    public function store(StoreMenuRequest $request): RedirectResponse
    {
        Product::create($request->validated() + ['is_active' => true]);

        return redirect()->route('owner.menu.index')->with('status', 'Menu berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::where('type', 'product')->orderBy('name')->get();

        return view('owner.menu.edit', compact('product', 'categories'));
    }

    public function update(UpdateMenuRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return redirect()->route('owner.menu.index')->with('status', 'Menu berhasil diperbarui.');
    }

    public function toggleActive(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        return redirect()->route('owner.menu.index')->with(
            'status',
            $product->is_active ? 'Menu diaktifkan kembali.' : 'Menu dinonaktifkan.'
        );
    }
}
