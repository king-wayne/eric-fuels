@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')
    <div class="page-title">
        <div>
            <h1>Edit Employee</h1>
            <p class="muted">Update employee details and station assignment.</p>
        </div>
    </div>

    <div class="card">
        <form class="form-grid" action="{{ route('employees.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')

            <div>
                <label>Full Name</label>
                <input type="text" name="name" value="{{ old('name', $employee->name) }}" required>
            </div>

            <div>
                <label>Station</label>
                <select name="station_id" required>
                    @foreach($stations as $station)
                        <option value="{{ $station->id }}" {{ $employee->station_id === $station->id ? 'selected' : '' }}>{{ $station->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Role</label>
                <input type="text" name="role" value="{{ old('role', $employee->role) }}">
            </div>

            <div>
                <label>Status</label>
                <select name="status" required>
                    <option value="active" {{ $employee->status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $employee->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $employee->email) }}">
            </div>

            <div>
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}">
            </div>

            <div>
                <label>Hire Date</label>
                <input type="date" name="hired_at" value="{{ old('hired_at', optional($employee->hired_at)->format('Y-m-d')) }}">
            </div>

            <div class="full-width">
                <button type="submit" class="primary">Update Employee</button>
            </div>
        </form>
    </div>
@endsection
