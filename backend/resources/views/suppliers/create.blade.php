@extends('layouts.app')

@section('title', 'Add Supplier')

@section('content')
    <div class="page-title">
        <div>
            <h1>Add Supplier</h1>
            <p class="muted">Capture supplier details and purchase relationships.</p>
        </div>
    </div>

    <div class="card">
        <form class="form-grid" action="{{ route('suppliers.store') }}" method="POST">
            @csrf

            <div>
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div>
                <label>Contact Person</label>
                <input type="text" name="contact_person" value="{{ old('contact_person') }}">
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}">
            </div>

            <div>
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}">
            </div>

            <div class="full-width">
                <label>Address</label>
                <textarea name="address">{{ old('address') }}</textarea>
            </div>

            <div class="full-width">
                <label>Payment Terms</label>
                <input type="text" name="payment_terms" value="{{ old('payment_terms') }}">
            </div>

            <div class="full-width">
                <button type="submit" class="primary">Save Supplier</button>
            </div>
        </form>
    </div>
@endsection
