@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <div class="page-title">
        <div>
            <h1>Reports</h1>
            <p class="muted">Analyze revenue, inventory risk, and recent activity across the network.</p>
        </div>
    </div>

    <div class="card-grid">
        <div class="card">
            <h3>Total Revenue</h3>
            <p class="metric">${{ number_format($totalRevenue, 2) }}</p>
            <p class="muted">All-time sales value</p>
        </div>
        <div class="card">
            <h3>Purchases</h3>
            <p class="metric">${{ number_format($totalPurchases, 2) }}</p>
            <p class="muted">Total purchase cost</p>
        </div>
        <div class="card">
            <h3>Fuel Stock</h3>
            <p class="metric">{{ number_format($totalStock, 3) }} L</p>
            <p class="muted">Current inventory volume</p>
        </div>
        <div class="card">
            <h3>Active Stations</h3>
            <p class="metric">{{ $stationCount }}</p>
            <p class="muted">Locations managed</p>
        </div>
    </div>

    <div class="card-grid">
        <div class="card">
            <h4>Team and Customers</h4>
            <p class="metric">{{ $employeeCount }} Employees</p>
            <p class="metric">{{ $customerCount }} Customers</p>
            <p class="metric">{{ $supplierCount }} Suppliers</p>
        </div>
        <div class="card">
            <h4>Top Stations</h4>
            <ul class="report-list">
                @foreach($topStations as $station)
                    <li>{{ $station->name }} — ${{ number_format($station->sales_sum_total_amount, 2) }}</li>
                @endforeach
            </ul>
        </div>
        <div class="card">
            <h4>Low Stock Alerts</h4>
            <ul class="report-list">
                @forelse($lowStock as $fuel)
                    <li>{{ $fuel->name }} — {{ number_format($fuel->stock_liters, 3) }} L</li>
                @empty
                    <li>No low-stock items</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="card-grid">
        <div class="card full-width">
            <h3>Recent Sales</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Station</th>
                            <th>Fuel</th>
                            <th>Total</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentSales as $sale)
                            <tr>
                                <td>{{ $sale->station?->name }}</td>
                                <td>{{ $sale->fuelProduct?->name }}</td>
                                <td>${{ number_format($sale->total_amount, 2) }}</td>
                                <td>{{ $sale->sale_time }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card full-width">
            <h3>Recent Purchases</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Supplier</th>
                            <th>Fuel</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentPurchases as $purchase)
                            <tr>
                                <td>{{ $purchase->supplier?->name }}</td>
                                <td>{{ $purchase->fuelProduct?->name }}</td>
                                <td>{{ number_format($purchase->quantity_liters, 3) }}</td>
                                <td>${{ number_format($purchase->total_cost, 2) }}</td>
                                <td>{{ optional($purchase->received_at)->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
