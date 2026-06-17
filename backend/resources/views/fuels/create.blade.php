@extends('layouts.app')

@section('title', 'Add Fuel')

@section('content')
    <div class="page-title">
        <div>
            <h1>Add Fuel Product</h1>
            <p class="muted">Add new fuel items and manage replenishment across your stations.</p>
        </div>
    </div>

    <div class="card">
        <form class="form-grid" action="{{ route('fuels.store') }}" method="POST">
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
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div>
                <label>Code</label>
                <input type="text" name="code" value="{{ old('code') }}" required>
            </div>

            <div>
                <label>Price per Liter</label>
                <input type="number" step="0.01" name="price_per_liter" value="{{ old('price_per_liter') }}" required>
            </div>

            <div>
                <label>Stock Liters</label>
                <input type="number" step="0.001" name="stock_liters" value="{{ old('stock_liters') }}" required>
            </div>

            <div>
                <label>Reorder Level</label>
                <input type="number" step="0.001" name="reorder_level" value="{{ old('reorder_level') }}" required>
            </div>

            <div>
                <label>Status</label>
                <select name="status" required>
                    <option value="available">Available</option>
                    <option value="unavailable">Unavailable</option>
                </select>
            </div>

            <div class="full-width">
                <button type="submit" class="primary">Save Fuel</button>
            </div>
        </form>
    </div>
@endsection
