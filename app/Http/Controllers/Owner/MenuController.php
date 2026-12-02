<?php

namespace App\Http\Controllers\Owner;

use App\Exports\MenuExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Menu\StoreMenuRequest;
use App\Http\Requests\Menu\UpdateMenuRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * FR-05 s/d FR-08: kelola menu (produk). Tidak ada hard delete - produk
 * yang sudah pernah dipakai di resep/transaksi hanya bisa dinonaktifkan.
 */
class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::where('type', 'product')->orderBy('name')->get();

        $activeCategoryId = $request->integer('category') ?: null;
        if ($activeCategoryId !== null && ! $categories->contains('id', $activeCategoryId)) {
            $activeCategoryId = null;
        }

        $products = Product::with('category')
            ->when($activeCategoryId, fn ($query) => $query->where('category_id', $activeCategoryId))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('owner.menu.index', compact('products', 'categories', 'activeCategoryId'));
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $categories = Category::where('type', 'product')->orderBy('name')->get();

        $activeCategoryId = $request->integer('category') ?: null;
        if ($activeCategoryId !== null && ! $categories->contains('id', $activeCategoryId)) {
            $activeCategoryId = null;
        }

        $products = Product::with('category')
            ->when($activeCategoryId, fn ($query) => $query->where('category_id', $activeCategoryId))
            ->orderBy('name')
            ->get();

        return Excel::download(new MenuExport($products), 'menu-'.now()->format('Ymd').'.xlsx');
    }

    public function create(): View
    {
        $categories = Category::where('type', 'product')->orderBy('name')->get();

        return view('owner.menu.create', compact('categories'));
    }

    public function store(StoreMenuRequest $request): RedirectResponse
    {
        Product::create($request->validated() + [
            'is_active' => true,
            'is_semi_finished' => $request->boolean('is_semi_finished'),
        ]);

        return redirect()->route('owner.menu.index')->with('status', 'Menu berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::where('type', 'product')->orderBy('name')->get();

        return view('owner.menu.edit', compact('product', 'categories'));
    }

    public function update(UpdateMenuRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated() + [
            'is_semi_finished' => $request->boolean('is_semi_finished'),
        ]);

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
