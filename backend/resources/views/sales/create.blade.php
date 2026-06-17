@extends('layouts.app')

@section('title', 'Record Sale')

@section('content')
    <div class="page-title">
        <div>
            <h1>Record Sale</h1>
            <p class="muted">Capture every transaction with full station, product, and payment details.</p>
        </div>
    </div>

    <div class="card">
        <form class="form-grid" action="{{ route('sales.store') }}" method="POST">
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
                <label>Fuel Product</label>
                <select name="fuel_product_id" required>
                    @foreach($fuels as $fuel)
                        <option value="{{ $fuel->id }}">{{ $fuel->name }} - {{ $fuel->station->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Liters</label>
                <input type="number" step="0.001" name="liters" value="{{ old('liters') }}" required>
            </div>

            <div>
                <label>Unit Price</label>
                <input type="number" step="0.01" name="unit_price" value="{{ old('unit_price') }}" required>
            </div>

            <div>
                <label>Payment Method</label>
                <select name="payment_method" required>
                    <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="card" {{ old('payment_method') === 'card' ? 'selected' : '' }}>Card</option>
                    <option value="mobile" {{ old('payment_method') === 'mobile' ? 'selected' : '' }}>Mobile</option>
                </select>
            </div>

            <div>
                <label>Shift</label>
                <input type="text" name="shift" value="{{ old('shift') }}">
            </div>

            <div class="full-width">
                <button type="submit" class="primary">Save Sale</button>
            </div>
        </form>
    </div>
@endsection
