@extends('layouts.app')

@section('title', 'Sales')

@section('content')
    <div class="page-title">
        <div>
            <h1>Sales</h1>
            <p class="muted">Track recent transactions, revenue, and payment patterns across your network.</p>
        </div>
        <a class="secondary" href="{{ route('sales.create') }}">Record Sale</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Station</th>
                    <th>Fuel</th>
                    <th>Liters</th>
                    <th>Total</th>
                    <th>Method</th>
                    <th>Shift</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sales as $sale)
                    <tr>
                        <td>{{ $sale->station->name }}</td>
                        <td>{{ $sale->fuelProduct->name }}</td>
                        <td>{{ number_format($sale->liters, 3) }} L</td>
                        <td>${{ number_format($sale->total_amount, 2) }}</td>
                        <td>{{ ucfirst($sale->payment_method) }}</td>
                        <td>{{ $sale->shift ?? 'N/A' }}</td>
                        <td>{{ $sale->sale_time }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
