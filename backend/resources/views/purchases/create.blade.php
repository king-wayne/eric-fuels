@extends('layouts.app')

@section('title', 'New Purchase')

@section('content')
    <div class="page-title">
        <div>
            <h1>New Purchase</h1>
            <p class="muted">Record incoming fuel shipments and supplier invoices.</p>
        </div>
    </div>

    <div class="card">
        <form class="form-grid" action="{{ route('purchases.store') }}" method="POST">
            @csrf

            <div>
                <label>Station</label>
                <select name="station_id" required>
                    @foreach($stations as $station)
                        <option value="{{ $station->id }}">{{ $station->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Supplier</label>
                <select name="supplier_id" required>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Fuel Product</label>
                <select name="fuel_product_id" required>
                    @foreach($fuels as $fuel)
                        <option value="{{ $fuel->id }}">{{ $fuel->name }} — {{ $fuel->station?->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Quantity (Liters)</label>
                <input type="number" step="0.001" name="quantity_liters" value="{{ old('quantity_liters') }}" required>
            </div>

            <div>
                <label>Unit Cost</label>
                <input type="number" step="0.01" name="unit_cost" value="{{ old('unit_cost') }}" required>
            </div>

            <div>
                <label>Received Date</label>
                <input type="date" name="received_at" value="{{ old('received_at', now()->format('Y-m-d')) }}" required>
            </div>

            <div>
                <label>Invoice Number</label>
                <input type="text" name="invoice_number" value="{{ old('invoice_number') }}">
            </div>

            <div class="full-width">
                <button type="submit" class="primary">Save Purchase</button>
            </div>
        </form>
    </div>
@endsection
