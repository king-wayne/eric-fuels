<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\FuelProduct;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function index()
    {
        return Purchase::with(['station', 'supplier', 'fuelProduct'])->latest()->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'station_id' => 'required|exists:stations,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'fuel_product_id' => 'required|exists:fuel_products,id',
            'quantity_liters' => 'required|numeric|min:0.1',
            'unit_cost' => 'required|numeric|min:0',
            'received_at' => 'required|date',
            'invoice_number' => 'nullable|string|max:255',
        ]);

        $data['total_cost'] = $data['quantity_liters'] * $data['unit_cost'];

        $purchase = Purchase::create($data);
        FuelProduct::find($data['fuel_product_id'])->increment('stock_liters', $data['quantity_liters']);

        return $purchase->load(['station', 'supplier', 'fuelProduct']);
    }

    public function show(Purchase $purchase)
    {
        return $purchase->load(['station', 'supplier', 'fuelProduct']);
    }

    public function destroy(Purchase $purchase)
    {
        $purchase->delete();
        return response()->json(['message' => 'Purchase deleted']);
    }
}
