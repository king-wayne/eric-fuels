<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\FuelProduct;
use App\Models\Station;
use Illuminate\Http\Request;

class FuelController extends Controller
{
    public function index()
    {
        return view('fuels.index', ['fuels' => FuelProduct::with('station')->get()]);
    }

    public function create()
    {
        return view('fuels.create', ['stations' => Station::all()]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'station_id' => 'required|exists:stations,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:fuel_products,code',
            'price_per_liter' => 'required|numeric|min:0',
            'stock_liters' => 'required|numeric|min:0',
            'reorder_level' => 'required|numeric|min:0',
            'status' => 'required|in:available,unavailable',
        ]);

        FuelProduct::create($request->all());

        return redirect()->route('fuels.index')->with('success', 'Fuel product added successfully.');
    }

    public function edit(FuelProduct $fuel)
    {
        return view('fuels.edit', ['fuel' => $fuel, 'stations' => Station::all()]);
    }

    public function update(Request $request, FuelProduct $fuel)
    {
        $request->validate([
            'station_id' => 'required|exists:stations,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:fuel_products,code,' . $fuel->id,
            'price_per_liter' => 'required|numeric|min:0',
            'stock_liters' => 'required|numeric|min:0',
            'reorder_level' => 'required|numeric|min:0',
            'status' => 'required|in:available,unavailable',
        ]);

        $fuel->update($request->all());

        return redirect()->route('fuels.index')->with('success', 'Fuel product updated successfully.');
    }

    public function destroy(FuelProduct $fuel)
    {
        $fuel->delete();

        return redirect()->route('fuels.index')->with('success', 'Fuel product removed successfully.');
    }
}
