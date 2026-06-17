<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\FuelProduct;
use App\Models\Sale;
use App\Models\Station;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSales = Sale::sum('total_amount');
        $totalLiters = Sale::sum('liters');
        $stationCount = Station::count();
        $fuelCount = FuelProduct::count();
        $employeeCount = Employee::count();
        $customerCount = Customer::count();
        $supplierCount = Supplier::count();
        $stations = Station::withCount('sales')->orderByDesc('sales_count')->get();
        $fuelProducts = FuelProduct::orderBy('stock_liters', 'desc')->limit(10)->get();
        $lowStock = FuelProduct::whereColumn('stock_liters', '<', 'reorder_level')->get();
        $todaySales = Sale::whereDate('sale_time', today())->sum('total_amount');

        $weeklySalesData = Sale::selectRaw('DATE(sale_time) as date, SUM(total_amount) as total')
            ->whereBetween('sale_time', [Carbon::today()->subDays(6)->startOfDay(), Carbon::today()->endOfDay()])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $weeklySales = collect();
        for ($days = 6; $days >= 0; $days--) {
            $date = Carbon::today()->subDays($days)->toDateString();
            $weeklySales->push([
                'label' => Carbon::parse($date)->format('D'),
                'value' => round($weeklySalesData->get($date)->total ?? 0, 2),
            ]);
        }

        return view('dashboard', compact(
            'totalSales',
            'totalLiters',
            'stationCount',
            'fuelCount',
            'employeeCount',
            'customerCount',
            'supplierCount',
            'stations',
            'fuelProducts',
            'lowStock',
            'todaySales',
            'weeklySales'
        ));
    }
}

