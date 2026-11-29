<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Http\Requests\Production\StoreProductionPlanRequest;
use App\Http\Requests\Production\UpdateProductionPlanRequest;
use App\Models\Product;
use App\Models\ProductionPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * FR-20: rencana produksi.
 */
class ProductionPlanController extends Controller
{
    public function index(): View
    {
        $plans = ProductionPlan::with('product')->latest('planned_date')->paginate(15);
        $products = Product::active()->orderBy('name')->get();

        return view('production.plans.index', compact('plans', 'products'));
    }

    public function create(): View
    {
        $products = Product::active()->orderBy('name')->get();

        return view('production.plans.create', compact('products'));
    }

    public function store(StoreProductionPlanRequest $request): RedirectResponse
    {
        ProductionPlan::create($request->validated() + ['created_by' => auth()->id()]);

        return redirect()->route('production.plans.index')->with('status', 'Rencana produksi berhasil dibuat.');
    }

    public function edit(ProductionPlan $plan): View
    {
        $products = Product::active()->orderBy('name')->get();

        return view('production.plans.edit', compact('plan', 'products'));
    }

    public function update(UpdateProductionPlanRequest $request, ProductionPlan $plan): RedirectResponse
    {
        $plan->update($request->validated());

        return redirect()->route('production.plans.index')->with('status', 'Rencana produksi berhasil diperbarui.');
    }
}