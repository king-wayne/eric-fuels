<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\FuelProduct;
use Illuminate\Http\Request;

class FuelController extends Controller
{
    public function index()
    {
        return FuelProduct::with('station')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'station_id' => 'required|exists:stations,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:fuel_products,code',
            'price_per_liter' => 'required|numeric|min:0',
            'stock_liters' => 'required|numeric|min:0',
            'reorder_level' => 'required|numeric|min:0',
            'status' => 'required|in:available,unavailable'
        ]);

        return FuelProduct::create($data);
    }

    public function show(FuelProduct $fuel)
    {
        return $fuel->load('station');
    }

    public function update(Request $request, FuelProduct $fuel)
    {
        $data = $request->validate([
            'station_id' => 'sometimes|exists:stations,id',
            'name' => 'sometimes|string|max:255',
            'code' => 'sometimes|string|max:50|unique:fuel_products,code,' . $fuel->id,
            'price_per_liter' => 'sometimes|numeric|min:0',
            'stock_liters' => 'sometimes|numeric|min:0',
            'reorder_level' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|in:available,unavailable'
        ]);

        $fuel->update($data);

        return $fuel;
    }

    public function destroy(FuelProduct $fuel)
    {
        $fuel->delete();
        return response()->json(['message' => 'Fuel product deleted']);
    }
}
