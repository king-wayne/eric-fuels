<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\FuelProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function daily(Request $request)
    {
        $stationId = $request->query('station_id');

        $query = Sale::query();

        if ($stationId) {
            $query->where('station_id', $stationId);
        }

        return $query->selectRaw('DATE(sale_time) as date, SUM(total_amount) as revenue, SUM(liters) as liters_sold')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();
    }

    public function monthly(Request $request)
    {
        $stationId = $request->query('station_id');

        $query = Sale::query();

        if ($stationId) {
            $query->where('station_id', $stationId);
        }

        return $query->selectRaw('YEAR(sale_time) as year, MONTH(sale_time) as month, SUM(total_amount) as revenue, SUM(liters) as liters_sold')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();
    }

    public function stationSummary(Request $request)
    {
        $stationId = $request->query('station_id');

        $summary = [];

        $summary['total_sales'] = Sale::when($stationId, fn($q) => $q->where('station_id', $stationId))->sum('total_amount');
        $summary['total_liters'] = Sale::when($stationId, fn($q) => $q->where('station_id', $stationId))->sum('liters');
        $summary['fuel_levels'] = FuelProduct::when($stationId, fn($q) => $q->where('station_id', $stationId))->get(['name', 'stock_liters', 'reorder_level']);

        return response()->json($summary);
    }
}
