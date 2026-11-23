<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Http\Requests\Production\StoreProductionPlanRequest;
use App\Http\Requests\Production\UpdateProductionPlanRequest;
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

        return view('production.plans.index', compact('plans'));
    }

    public function create(): View
    {
        return view('production.plans.create');
    }

    public function store(StoreProductionPlanRequest $request): RedirectResponse
    {
        ProductionPlan::create($request->validated() + ['created_by' => auth()->id()]);

        return redirect()->route('production.plans.index')->with('status', 'Rencana produksi berhasil dibuat.');
    }

    public function edit(ProductionPlan $plan): View
    {
        return view('production.plans.edit', compact('plan'));
    }

    public function update(UpdateProductionPlanRequest $request, ProductionPlan $plan): RedirectResponse
    {
        $plan->update($request->validated());

        return redirect()->route('production.plans.index')->with('status', 'Rencana produksi berhasil diperbarui.');
    }
}