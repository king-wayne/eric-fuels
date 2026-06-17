@extends('layouts.app')

@section('title', 'Employees')

@section('content')
    <div class="page-title">
        <div>
            <h1>Employees</h1>
            <p class="muted">Track staff assignment and active personnel across all stations.</p>
        </div>
        <a class="secondary" href="{{ route('employees.create') }}">Add Employee</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Station</th>
                    <th>Role</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $employee)
                    <tr>
                        <td>{{ $employee->name }}</td>
                        <td>{{ $employee->station?->name ?? '—' }}</td>
                        <td>{{ $employee->role ?? 'Staff' }}</td>
                        <td>{{ $employee->phone }}</td>
                        <td><span class="status-badge {{ $employee->status === 'active' ? 'status-active' : 'status-inactive' }}">{{ ucfirst($employee->status) }}</span></td>
                        <td>
                            <a href="{{ route('employees.edit', $employee) }}">Edit</a>
                            <form action="{{ route('employees.destroy', $employee) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link-button">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
