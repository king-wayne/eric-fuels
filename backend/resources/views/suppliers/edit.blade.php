@extends('layouts.app')

@section('title', 'Edit Supplier')

@section('content')
    <div class="page-title">
        <div>
            <h1>Edit Supplier</h1>
            <p class="muted">Update supplier contact or payment information.</p>
        </div>
    </div>

    <div class="card">
        <form class="form-grid" action="{{ route('suppliers.update', $supplier) }}" method="POST">
            @csrf
            @method('PUT')

            <div>
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name', $supplier->name) }}" required>
            </div>

            <div>
                <label>Contact Person</label>
                <input type="text" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}">
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $supplier->email) }}">
            </div>

            <div>
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}">
            </div>

            <div class="full-width">
                <label>Address</label>
                <textarea name="address">{{ old('address', $supplier->address) }}</textarea>
            </div>

            <div class="full-width">
                <label>Payment Terms</label>
                <input type="text" name="payment_terms" value="{{ old('payment_terms', $supplier->payment_terms) }}">
            </div>

            <div class="full-width">
                <button type="submit" class="primary">Update Supplier</button>
            </div>
        </form>
    </div>
@endsection
