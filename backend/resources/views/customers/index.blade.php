@extends('layouts.app')

@section('title', 'Customers')

@section('content')
    <div class="page-title">
        <div>
            <h1>Customers</h1>
            <p class="muted">Track repeat buyers, vehicle numbers and customer loyalty.</p>
        </div>
        <a class="secondary" href="{{ route('customers.create') }}">Add Customer</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Vehicle</th>
                    <th>Loyalty</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $customer)
                    <tr>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->vehicle_number }}</td>
                        <td>{{ number_format($customer->loyalty_points, 0) }}</td>
                        <td>
                            <a href="{{ route('customers.edit', $customer) }}">Edit</a>
                            <form action="{{ route('customers.destroy', $customer) }}" method="POST" style="display:inline-block;">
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
