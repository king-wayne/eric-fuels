@extends('layouts.app')

@section('title', 'Add Employee')

@section('content')
    <div class="page-title">
        <div>
            <h1>Add Employee</h1>
            <p class="muted">Create a new employee profile and assign them to a station.</p>
        </div>
    </div>

    <div class="card">
        <form class="form-grid" action="{{ route('employees.store') }}" method="POST">
            @csrf

            <div>
                <label>Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div>
                <label>Station</label>
                <select name="station_id" required>
                    @foreach($stations as $station)
                        <option value="{{ $station->id }}">{{ $station->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Role</label>
                <input type="text" name="role" value="{{ old('role') }}" placeholder="Pump attendant, manager, supervisor">
            </div>

            <div>
                <label>Status</label>
                <select name="status" required>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}">
            </div>

            <div>
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}">
            </div>

            <div>
                <label>Hire Date</label>
                <input type="date" name="hired_at" value="{{ old('hired_at') }}">
            </div>

            <div class="full-width">
                <button type="submit" class="primary">Save Employee</button>
            </div>
        </form>
    </div>
@endsection
