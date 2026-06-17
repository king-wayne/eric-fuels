<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\FuelProduct;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function index()
    {
        return Sale::with(['station', 'fuelProduct', 'employee', 'customer'])->latest()->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'station_id' => 'required|exists:stations,id',
            'fuel_product_id' => 'required|exists:fuel_products,id',
            'employee_id' => 'nullable|exists:employees,id',
            'customer_id' => 'nullable|exists:customers,id',
            'liters' => 'required|numeric|min:0.1',
            'unit_price' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:100',
            'sale_time' => 'required|date',
            'shift' => 'nullable|string|max:50'
        ]);

        $data['total_amount'] = $data['liters'] * $data['unit_price'];

        $sale = Sale::create($data);

        FuelProduct::find($data['fuel_product_id'])->decrement('stock_liters', $data['liters']);

        return $sale->load(['station', 'fuelProduct', 'employee', 'customer']);
    }

    public function show(Sale $sale)
    {
        return $sale->load(['station', 'fuelProduct', 'employee', 'customer']);
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();
        return response()->json(['message' => 'Sale removed']);
    }
}
