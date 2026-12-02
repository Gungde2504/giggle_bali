<?php

namespace App\Http\Controllers\Warehouse;

use App\Exports\IngredientExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Ingredient\StoreIngredientRequest;
use App\Http\Requests\Ingredient\UpdateIngredientRequest;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * FR-25, FR-26 (ALUR §8): kelola data master bahan baku.
 * Tidak ada destroy - bahan dinonaktifkan (is_active) karena
 * direferensikan oleh resep, pembelian, dan pergerakan stok.
 */
class IngredientController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::where('type', 'ingredient')->orderBy('name')->get();

        $activeCategoryId = $request->integer('category') ?: null;
        if ($activeCategoryId !== null && ! $categories->contains('id', $activeCategoryId)) {
            $activeCategoryId = null;
        }

        $ingredients = Ingredient::with(['category', 'unit'])
            ->when($activeCategoryId, fn ($query) => $query->where('category_id', $activeCategoryId))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $units = Unit::orderBy('name')->get();

        return view('warehouse.ingredients.index', compact('ingredients', 'categories', 'units', 'activeCategoryId'));
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $categories = Category::where('type', 'ingredient')->orderBy('name')->get();

        $activeCategoryId = $request->integer('category') ?: null;
        if ($activeCategoryId !== null && ! $categories->contains('id', $activeCategoryId)) {
            $activeCategoryId = null;
        }

        $ingredients = Ingredient::with(['category', 'unit'])
            ->when($activeCategoryId, fn ($query) => $query->where('category_id', $activeCategoryId))
            ->orderBy('name')
            ->get();

        return Excel::download(new IngredientExport($ingredients), 'bahan-baku-'.now()->format('Ymd').'.xlsx');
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