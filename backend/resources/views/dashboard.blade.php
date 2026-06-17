@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-title">
        <div>
            <h1>Executive Dashboard</h1>
            <p class="muted">A modern operations view for your station network, inventory, and sales performance.</p>
        </div>
    </div>

    <div class="dashboard-shell">
        <aside class="dashboard-sidebar">
            <div class="card sidebar-card">
                <h3>Quick Actions</h3>
                <div class="quick-actions" role="toolbar" aria-label="Quick actions">
                    <a class="quick-action pulse" href="{{ route('stations.create') }}">
                        <span class="qa-icon"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2l7 6v10a1 1 0 0 1-1 1h-4v-6H10v6H6a1 1 0 0 1-1-1V8l7-6z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        Add new station
                    </a>
                    <a class="quick-action" href="{{ route('fuels.create') }}">
                        <span class="qa-icon"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2s5 4.5 5 8.5a5 5 0 1 1-10 0C7 6.5 12 2 12 2z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        Add fuel product
                    </a>
                    <a class="quick-action" href="{{ route('sales.create') }}">
                        <span class="qa-icon"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 7h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        Record a sale
                    </a>
                    <a class="quick-action" href="{{ route('purchases.create') }}">
                        <span class="qa-icon"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 8v6" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M8 12h8" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        Log a purchase
                    </a>
                    <a class="quick-action" href="{{ route('reports.index') }}">
                        <span class="qa-icon"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M21 15V8a2 2 0 0 0-2-2H7L3 8v7a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        Open analytics
                    </a>
                </div>
            </div>

            <div class="card sidebar-card">
                <h3>Low Stock Alerts</h3>
                <ul class="report-list">
                    @forelse($lowStock as $fuel)
                        <li>{{ $fuel->name }} — {{ number_format($fuel->stock_liters, 3) }} L</li>
                    @empty
                        <li>No low-stock items at the moment.</li>
                    @endforelse
                </ul>
            </div>
        </aside>

        <main class="dashboard-main">
            <div class="action-bar">
                <a href="{{ route('stations.create') }}">New Station</a>
                <a href="{{ route('fuels.create') }}">Add Fuel</a>
                <a href="{{ route('sales.create') }}">Record Sale</a>
                <a href="{{ route('purchases.create') }}">New Purchase</a>
                <a href="{{ route('reports.index') }}">View Reports</a>
            </div>

            <div class="card-grid">
        <div class="card">
            <h3>Total Revenue</h3>
            <p class="metric">${{ number_format($totalSales, 2) }}</p>
            <p class="muted">Revenue generated across all stations.</p>
        </div>
        <div class="card">
            <h3>Total Liters Sold</h3>
            <p class="metric">{{ number_format($totalLiters, 3) }} L</p>
            <p class="muted">Fuel volume sold to customers.</p>
        </div>
        <div class="card">
            <h3>Today Sales</h3>
            <p class="metric">${{ number_format($todaySales, 2) }}</p>
            <p class="muted">Revenue generated so far today.</p>
        </div>
        <div class="card">
            <h3>Stations</h3>
            <p class="metric">{{ $stationCount }}</p>
            <p class="muted">Active retail locations.</p>
        </div>
        <div class="card">
            <h3>Fuel Products</h3>
            <p class="metric">{{ $fuelCount }}</p>
            <p class="muted">Fuel items tracked in inventory.</p>
        </div>
        <div class="card">
            <h3>Employees</h3>
            <p class="metric">{{ $employeeCount }}</p>
            <p class="muted">Total staff across stations.</p>
        </div>
        <div class="card">
            <h3>Customers</h3>
            <p class="metric">{{ $customerCount }}</p>
            <p class="muted">Registered customer profiles.</p>
        </div>
    </div>

    <div class="card-grid">
        <div class="card full-width">
            <h3>Top Performing Stations</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Station</th>
                            <th>Sales Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stations as $station)
                            <tr>
                                <td>{{ $station->name }}</td>
                                <td>{{ $station->sales_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card-grid">
        <div class="card chart-card">
            <h3>Weekly Revenue Trend</h3>
            <p class="muted">Collected sales totals across the last 7 days.</p>
            <div class="bar-chart">
                @foreach($weeklySales as $sale)
                    <div class="bar-row">
                        <span class="bar-label">{{ $sale['label'] }}</span>
                        <span class="bar-track">
                            <span class="bar-fill" style="width: {{ $sale['value'] > 0 ? min(100, ($sale['value'] / max($weeklySales->pluck('value')->max(), 1)) * 100) : 3 }}%"></span>
                        </span>
                        <span class="bar-value">${{ number_format($sale['value'], 2) }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card chart-card">
            <h3>Station Sales Contribution</h3>
            <p class="muted">Compare station performance by total transaction count.</p>
            <div class="bar-chart">
                @php
                    $maxStationSales = max($stations->pluck('sales_count')->max(), 1);
                @endphp
                @foreach($stations->take(6) as $station)
                    <div class="bar-row">
                        <span class="bar-label">{{ \Illuminate\Support\Str::limit($station->name, 16) }}</span>
                        <span class="bar-track">
                            <span class="bar-fill" style="width: {{ ($station->sales_count / $maxStationSales) * 100 }}%"></span>
                        </span>
                        <span class="bar-value">{{ $station->sales_count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card-grid">
        <div class="card full-width">
            <h3>Inventory Risk</h3>
            <p class="muted">Fuel products below reorder level are critical for your supply chain.</p>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Stock</th>
                            <th>Reorder Level</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStock as $fuel)
                            <tr>
                                <td>{{ $fuel->name }}</td>
                                <td>{{ number_format($fuel->stock_liters, 3) }} L</td>
                                <td>{{ number_format($fuel->reorder_level, 3) }} L</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">No products below reorder level.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card-grid">
        <div class="card full-width">
            <h3>Top Stocked Fuel Products</h3>
            <p class="muted">Review the current inventory leaders and consumption-ready fuel types.</p>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Fuel Product</th>
                            <th>Station</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($fuelProducts as $fuel)
                            <tr>
                                <td>{{ $fuel->name }}</td>
                                <td>{{ $fuel->station?->name ?? '—' }}</td>
                                <td>{{ number_format($fuel->stock_liters, 3) }} L</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">No fuel products available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
        </main>
    </div>
@endsection
