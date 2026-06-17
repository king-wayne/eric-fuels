@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
    <div class="page-title">
        <div>
            <h1>Edit Customer</h1>
            <p class="muted">Update customer contact and loyalty profile.</p>
        </div>
    </div>

    <div class="card">
        <form class="form-grid" action="{{ route('customers.update', $customer) }}" method="POST">
            @csrf
            @method('PUT')

            <div>
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name', $customer->name) }}" required>
            </div>

            <div>
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}">
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $customer->email) }}">
            </div>

            <div>
                <label>Vehicle Number</label>
                <input type="text" name="vehicle_number" value="{{ old('vehicle_number', $customer->vehicle_number) }}">
            </div>

            <div>
                <label>Loyalty Points</label>
                <input type="number" min="0" name="loyalty_points" value="{{ old('loyalty_points', $customer->loyalty_points) }}">
            </div>

            <div class="full-width">
                <button type="submit" class="primary">Update Customer</button>
            </div>
        </form>
    </div>
@endsection
