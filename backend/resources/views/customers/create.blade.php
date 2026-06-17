@extends('layouts.app')

@section('title', 'Add Customer')

@section('content')
    <div class="page-title">
        <div>
            <h1>Add Customer</h1>
            <p class="muted">Save customer details for loyalty and purchase history.</p>
        </div>
    </div>

    <div class="card">
        <form class="form-grid" action="{{ route('customers.store') }}" method="POST">
            @csrf

            <div>
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div>
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}">
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}">
            </div>

            <div>
                <label>Vehicle Number</label>
                <input type="text" name="vehicle_number" value="{{ old('vehicle_number') }}">
            </div>

            <div>
                <label>Loyalty Points</label>
                <input type="number" min="0" name="loyalty_points" value="{{ old('loyalty_points', 0) }}">
            </div>

            <div class="full-width">
                <button type="submit" class="primary">Save Customer</button>
            </div>
        </form>
    </div>
@endsection
