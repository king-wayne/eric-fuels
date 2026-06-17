@extends('layouts.app')

@section('title', 'Edit Station')

@section('content')
    <div class="page-title">
        <div>
            <h1>Edit Station</h1>
            <p class="muted">Review and update station metadata from one place.</p>
        </div>
    </div>

    <div class="card">
        <form class="form-grid" action="{{ route('stations.update', $station) }}" method="POST">
            @csrf
            @method('PUT')

            <div>
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name', $station->name) }}" required>
            </div>

            <div>
                <label>Status</label>
                <select name="status" required>
                    <option value="active" {{ $station->status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $station->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div>
                <label>Location</label>
                <input type="text" name="location" value="{{ old('location', $station->location) }}">
            </div>

            <div>
                <label>Manager</label>
                <input type="text" name="manager_name" value="{{ old('manager_name', $station->manager_name) }}">
            </div>

            <div>
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $station->phone) }}">
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $station->email) }}">
            </div>

            <div class="full-width">
                <label>Address</label>
                <textarea name="address">{{ old('address', $station->address) }}</textarea>
            </div>

            <div class="full-width">
                <button type="submit" class="primary">Update Station</button>
            </div>
        </form>
    </div>
@endsection
