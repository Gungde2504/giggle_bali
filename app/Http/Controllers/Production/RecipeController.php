<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Http\Requests\Recipe\StoreRecipeRequest;
use App\Http\Requests\Recipe\UpdateRecipeRequest;
use App\Models\Ingredient;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * FR-17, FR-18 (ALUR_PROSES Sec5): kelola resep/BOM per produk.
 * Setiap simpan = versi baru (product_recipes.effective_date +
 * is_active), bukan edit in-place, supaya histori perhitungan
 * (FR-24, PRD Sec8.11) tidak berubah tanpa jejak.
 */
class RecipeController extends Controller
{
    public function index(): View
    {
        $products = Product::with(['category', 'recipes' => fn ($query) => $query->where('is_active', true)->with('items')])
            ->orderBy('name')
            ->paginate(15);

        $ingredients = Ingredient::active()->with('unit')->orderBy('name')->get();

        return view('production.recipes.index', compact('products', 'ingredients'));
    }

    public function create(Product $product): View
    {
        abort_if(
            $product->recipes()->where('is_active', true)->exists(),
            409,
            'Produk ini sudah punya resep aktif, gunakan ubah resep.'
        );

        $ingredients = Ingredient::active()->with('unit')->orderBy('name')->get();

        return view('production.recipes.create', compact('product', 'ingredients'));
    }

    public function store(StoreRecipeRequest $request, Product $product): RedirectResponse
    {
        abort_if(
            $product->recipes()->where('is_active', true)->exists(),
            409,
            'Produk ini sudah punya resep aktif, gunakan ubah resep.'
        );

        $this->saveNewVersion($product, $request->validated()['items']);

        return redirect()->route('production.recipes.index')->with('status', 'Resep berhasil dibuat.');
    }

    public function edit(Product $product): View
    {
        $recipe = $product->recipes()->where('is_active', true)->with('items')->firstOrFail();
        $ingredients = Ingredient::active()->with('unit')->orderBy('name')->get();

        return view('production.recipes.edit', compact('product', 'recipe', 'ingredients'));
    }

    public function update(UpdateRecipeRequest $request, Product $product): RedirectResponse
    {
        abort_unless(
            $product->recipes()->where('is_active', true)->exists(),
            404,
            'Produk ini belum punya resep, buat resep dulu.'
        );

        $this->saveNewVersion($product, $request->validated()['items']);

        return redirect()->route('production.recipes.index')->with('status', 'Resep berhasil diperbarui (versi baru dibuat).');
    }

    /**
     * @param array<int, array{ingredient_id:int, unit_id:int, quantity:float}> $items
     */
    private function saveNewVersion(Product $product, array $items): void
    {
        DB::transaction(function () use ($product, $items) {
            $product->recipes()->where('is_active', true)->update(['is_active' => false]);

            $recipe = $product->recipes()->create([
                'effective_date' => now()->toDateString(),
                'is_active' => true,
            ]);

            foreach ($items as $item) {
                $recipe->items()->create($item);
            }
        });
    }
}