@extends('layouts.app')

@section('title', 'Edit Fuel')

@section('content')
    <div class="page-title">
        <div>
            <h1>Edit Fuel Product</h1>
            <p class="muted">Update pricing, stock, and availability for this fuel item.</p>
        </div>
    </div>

    <div class="card">
        <form class="form-grid" action="{{ route('fuels.update', $fuel) }}" method="POST">
            @csrf
            @method('PUT')

            <div>
                <label>Station</label>
                <select name="station_id" required>
                    @foreach($stations as $station)
                        <option value="{{ $station->id }}" {{ $fuel->station_id === $station->id ? 'selected' : '' }}>{{ $station->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name', $fuel->name) }}" required>
            </div>

            <div>
                <label>Code</label>
                <input type="text" name="code" value="{{ old('code', $fuel->code) }}" required>
            </div>

            <div>
                <label>Price per Liter</label>
                <input type="number" step="0.01" name="price_per_liter" value="{{ old('price_per_liter', $fuel->price_per_liter) }}" required>
            </div>

            <div>
                <label>Stock Liters</label>
                <input type="number" step="0.001" name="stock_liters" value="{{ old('stock_liters', $fuel->stock_liters) }}" required>
            </div>

            <div>
                <label>Reorder Level</label>
                <input type="number" step="0.001" name="reorder_level" value="{{ old('reorder_level', $fuel->reorder_level) }}" required>
            </div>

            <div>
                <label>Status</label>
                <select name="status" required>
                    <option value="available" {{ $fuel->status === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="unavailable" {{ $fuel->status === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                </select>
            </div>

            <div class="full-width">
                <button type="submit" class="primary">Update Fuel</button>
            </div>
        </form>
    </div>
@endsection
