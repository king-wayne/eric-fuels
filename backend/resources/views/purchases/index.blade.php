@extends('layouts.app')

@section('title', 'Purchases')

@section('content')
    <div class="page-title">
        <div>
            <h1>Purchases</h1>
            <p class="muted">Track fuel purchases, invoices and supplier relationships.</p>
        </div>
        <a class="secondary" href="{{ route('purchases.create') }}">New Purchase</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Station</th>
                    <th>Supplier</th>
                    <th>Fuel</th>
                    <th>Qty (L)</th>
                    <th>Total Cost</th>
                    <th>Received</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchases as $purchase)
                    <tr>
                        <td>{{ $purchase->station?->name ?? '—' }}</td>
                        <td>{{ $purchase->supplier?->name ?? '—' }}</td>
                        <td>{{ $purchase->fuelProduct?->name ?? '—' }}</td>
                        <td>{{ number_format($purchase->quantity_liters, 3) }}</td>
                        <td>${{ number_format($purchase->total_cost, 2) }}</td>
                        <td>{{ optional($purchase->received_at)->format('Y-m-d') }}</td>
                        <td>
                            <a href="{{ route('purchases.edit', $purchase) }}">Edit</a>
                            <form action="{{ route('purchases.destroy', $purchase) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link-button">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
