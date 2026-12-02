<?php

namespace App\Http\Controllers\Warehouse;

use App\Exports\SupplierExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Purchasing\StoreSupplierRequest;
use App\Http\Requests\Purchasing\UpdateSupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * FR-33: kelola data pemasok.
 */
class SupplierController extends Controller
{
    public function index(): View
    {
        $suppliers = Supplier::orderBy('name')->paginate(15);

        return view('warehouse.suppliers.index', compact('suppliers'));
    }

    public function exportExcel(): BinaryFileResponse
    {
        $suppliers = Supplier::orderBy('name')->get();

        return Excel::download(new SupplierExport($suppliers), 'pemasok-'.now()->format('Ymd').'.xlsx');
    }

    public function create(): View
    {
        return view('warehouse.suppliers.create');
    }

    public function store(StoreSupplierRequest $request): RedirectResponse
    {
        Supplier::create($request->validated());

        return redirect()->route('warehouse.suppliers.index')->with('status', 'Pemasok berhasil ditambahkan.');
    }

    public function edit(Supplier $supplier): View
    {
        return view('warehouse.suppliers.edit', compact('supplier'));
    }

    public function update(UpdateSupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $supplier->update($request->validated());

        return redirect()->route('warehouse.suppliers.index')->with('status', 'Pemasok berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        if ($supplier->purchaseOrders()->exists()) {
            return redirect()->route('warehouse.suppliers.index')->with('error', 'Pemasok masih memiliki riwayat pembelian, tidak bisa dihapus.');
        }

        $supplier->delete();

        return redirect()->route('warehouse.suppliers.index')->with('status', 'Pemasok berhasil dihapus.');
    }
}