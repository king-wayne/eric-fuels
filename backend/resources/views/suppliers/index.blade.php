@extends('layouts.app')

@section('title', 'Suppliers')

@section('content')
    <div class="page-title">
        <div>
            <h1>Suppliers</h1>
            <p class="muted">Manage vendors, payment terms and supplier contacts.</p>
        </div>
        <a class="secondary" href="{{ route('suppliers.create') }}">Add Supplier</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Payment Terms</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($suppliers as $supplier)
                    <tr>
                        <td>{{ $supplier->name }}</td>
                        <td>{{ $supplier->contact_person }}</td>
                        <td>{{ $supplier->phone }}</td>
                        <td>{{ $supplier->email }}</td>
                        <td>{{ $supplier->payment_terms }}</td>
                        <td>
                            <a href="{{ route('suppliers.edit', $supplier) }}">Edit</a>
                            <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" style="display:inline-block;">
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
