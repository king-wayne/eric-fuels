<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\InventoryTransaction;
use App\Models\FuelProduct;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        return InventoryTransaction::with(['fuelProduct', 'station'])->latest()->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fuel_product_id' => 'required|exists:fuel_products,id',
            'station_id' => 'required|exists:stations,id',
            'transaction_type' => 'required|in:purchase,adjustment,transfer',
            'quantity_liters' => 'required|numeric|min:0.1',
            'reference' => 'nullable|string|max:255',
            'performed_by' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000'
        ]);

        $transaction = InventoryTransaction::create($data);

        if ($data['transaction_type'] === 'purchase') {
            FuelProduct::find($data['fuel_product_id'])->increment('stock_liters', $data['quantity_liters']);
        }

        return $transaction->load(['fuelProduct', 'station']);
    }

    public function show(InventoryTransaction $inventory)
    {
        return $inventory->load(['fuelProduct', 'station']);
    }

    public function destroy(InventoryTransaction $inventory)
    {
        $inventory->delete();
        return response()->json(['message' => 'Inventory transaction deleted']);
    }
}
