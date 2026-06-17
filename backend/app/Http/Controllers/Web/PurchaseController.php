<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\FuelProduct;
use App\Models\Purchase;
use App\Models\Station;
use App\Models\Supplier;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['station', 'supplier', 'fuelProduct'])->latest()->get();
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $stations = Station::all();
        $suppliers = Supplier::all();
        $fuels = FuelProduct::all();
        return view('purchases.create', compact('stations', 'suppliers', 'fuels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'station_id' => 'required|exists:stations,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'fuel_product_id' => 'required|exists:fuel_products,id',
            'quantity_liters' => 'required|numeric|min:0.1',
            'unit_cost' => 'required|numeric|min:0',
            'received_at' => 'required|date',
            'invoice_number' => 'nullable|string|max:255',
        ]);

        $data = $request->only(['station_id', 'supplier_id', 'fuel_product_id', 'quantity_liters', 'unit_cost', 'received_at', 'invoice_number']);
        $data['total_cost'] = $data['quantity_liters'] * $data['unit_cost'];

        Purchase::create($data);

        return redirect()->route('purchases.index')->with('success', 'Purchase recorded successfully.');
    }

    public function edit(Purchase $purchase)
    {
        $stations = Station::all();
        $suppliers = Supplier::all();
        $fuels = FuelProduct::all();
        return view('purchases.edit', compact('purchase', 'stations', 'suppliers', 'fuels'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        $request->validate([
            'station_id' => 'required|exists:stations,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'fuel_product_id' => 'required|exists:fuel_products,id',
            'quantity_liters' => 'required|numeric|min:0.1',
            'unit_cost' => 'required|numeric|min:0',
            'received_at' => 'required|date',
            'invoice_number' => 'nullable|string|max:255',
        ]);

        $data = $request->only(['station_id', 'supplier_id', 'fuel_product_id', 'quantity_liters', 'unit_cost', 'received_at', 'invoice_number']);
        $data['total_cost'] = $data['quantity_liters'] * $data['unit_cost'];

        $purchase->update($data);

        return redirect()->route('purchases.index')->with('success', 'Purchase updated successfully.');
    }

    public function destroy(Purchase $purchase)
    {
        $purchase->delete();

        return redirect()->route('purchases.index')->with('success', 'Purchase removed successfully.');
    }
}
