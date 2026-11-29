<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ingredient\StoreIngredientRequest;
use App\Http\Requests\Ingredient\UpdateIngredientRequest;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * FR-25, FR-26 (ALUR §8): kelola data master bahan baku.
 * Tidak ada destroy - bahan dinonaktifkan (is_active) karena
 * direferensikan oleh resep, pembelian, dan pergerakan stok.
 */
class IngredientController extends Controller
{
    public function index(): View
    {
        $ingredients = Ingredient::with(['category', 'unit'])
            ->orderBy('name')
            ->paginate(15);

        $categories = Category::where('type', 'ingredient')->orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('warehouse.ingredients.index', compact('ingredients', 'categories', 'units'));
    }

    public function create(): View
    {
        $categories = Category::where('type', 'ingredient')->orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('warehouse.ingredients.create', compact('categories', 'units'));
    }

    public function store(StoreIngredientRequest $request): RedirectResponse
    {
        Ingredient::create($request->validated() + ['is_active' => true]);

        return redirect()->route('warehouse.ingredients.index')->with('status', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit(Ingredient $ingredient): View
    {
        $categories = Category::where('type', 'ingredient')->orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('warehouse.ingredients.edit', compact('ingredient', 'categories', 'units'));
    }

    public function update(UpdateIngredientRequest $request, Ingredient $ingredient): RedirectResponse
    {
        $ingredient->update($request->validated());

        return redirect()->route('warehouse.ingredients.index')->with('status', 'Bahan baku berhasil diperbarui.');
    }

    public function toggleActive(Ingredient $ingredient): RedirectResponse
    {
        $ingredient->update(['is_active' => ! $ingredient->is_active]);

        return redirect()->route('warehouse.ingredients.index')->with('status', 'Status bahan baku berhasil diperbarui.');
    }
}