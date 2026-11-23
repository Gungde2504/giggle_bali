<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Services\Inventory\StockCardService;
use Illuminate\View\View;

/**
 * FR-28: kartu stok per bahan.
 */
class StockCardController extends Controller
{
    public function index(): View
    {
        $ingredients = Ingredient::active()->orderBy('name')->paginate(15);

        return view('warehouse.stock-cards.index', compact('ingredients'));
    }

    public function show(Ingredient $ingredient, StockCardService $stockCardService): View
    {
        $movements = $stockCardService->getCard($ingredient);

        return view('warehouse.stock-cards.show', compact('ingredient', 'movements'));
    }
}