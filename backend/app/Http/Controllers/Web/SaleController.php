<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\FuelProduct;
use App\Models\Sale;
use App\Models\Station;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index()
    {
        return view('sales.index', ['sales' => Sale::with(['station', 'fuelProduct'])->latest()->get()]);
    }

    public function create()
    {
        return view('sales.create', [
            'stations' => Station::all(),
            'fuels' => FuelProduct::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'station_id' => 'required|exists:stations,id',
            'fuel_product_id' => 'required|exists:fuel_products,id',
            'liters' => 'required|numeric|min:0.1',
            'unit_price' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:100',
            'shift' => 'nullable|string|max:50',
        ]);

        $data = $request->only(['station_id', 'fuel_product_id', 'liters', 'unit_price', 'payment_method', 'shift']);
        $data['total_amount'] = $data['liters'] * $data['unit_price'];
        $data['sale_time'] = now();

        Sale::create($data);
        FuelProduct::find($data['fuel_product_id'])->decrement('stock_liters', $data['liters']);

        return redirect()->route('sales.index')->with('success', 'Sale recorded successfully.');
    }
}
