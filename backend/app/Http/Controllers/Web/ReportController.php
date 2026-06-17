<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AccountingEntry;
use App\Models\Customer;
use App\Models\FuelProduct;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Station;
use App\Models\Supplier;

class ReportController extends Controller
{
    public function index()
    {
        $totalRevenue = Sale::sum('total_amount');
        $totalPurchases = Purchase::sum('total_cost');
        $totalStock = FuelProduct::sum('stock_liters');
        $stationCount = Station::count();
        $supplierCount = Supplier::count();
        $customerCount = Customer::count();
        $employeeCount = \App\Models\Employee::count();

        $topStations = Station::withSum('sales', 'total_amount')
            ->orderByDesc('sales_sum_total_amount')
            ->take(5)
            ->get();

        $lowStock = FuelProduct::whereColumn('stock_liters', '<', 'reorder_level')->get();
        $recentSales = Sale::with(['station', 'fuelProduct'])->latest()->take(10)->get();
        $recentPurchases = Purchase::with(['station', 'supplier', 'fuelProduct'])->latest()->take(10)->get();
        $accountingEntries = AccountingEntry::latest()->take(10)->get();

        return view('reports.index', compact(
            'totalRevenue',
            'totalPurchases',
            'totalStock',
            'stationCount',
            'supplierCount',
            'customerCount',
            'employeeCount',
            'topStations',
            'lowStock',
            'recentSales',
            'recentPurchases',
            'accountingEntries'
        ));
    }
}
