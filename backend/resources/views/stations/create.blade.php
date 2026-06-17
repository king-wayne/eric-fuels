@extends('layouts.app')

@section('title', 'Add Station')

@section('content')
    <div class="page-title">
        <div>
            <h1>Add Station</h1>
            <p class="muted">Create a new station and assign a manager for tracking.</p>
        </div>
    </div>

    <div class="card">
        <form class="form-grid" action="{{ route('stations.store') }}" method="POST">
            @csrf

            <div>
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div>
                <label>Status</label>
                <select name="status" required>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div>
                <label>Location</label>
                <input type="text" name="location" value="{{ old('location') }}">
            </div>

            <div>
                <label>Manager</label>
                <input type="text" name="manager_name" value="{{ old('manager_name') }}">
            </div>

            <div>
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}">
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}">
            </div>

            <div class="full-width">
                <label>Address</label>
                <textarea name="address">{{ old('address') }}</textarea>
            </div>

            <div class="full-width">
                <button type="submit" class="primary">Save Station</button>
            </div>
        </form>
    </div>
@endsection
