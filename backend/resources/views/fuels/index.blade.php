@extends('layouts.app')

@section('title', 'Fuel Products')

@section('content')
    <div class="page-title">
        <div>
            <h1>Fuel Products</h1>
            <p class="muted">Monitor pricing, stock levels, and fuel availability in one dashboard.</p>
        </div>
        <a class="secondary" href="{{ route('fuels.create') }}">Add Fuel</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Station</th>
                    <th>Price/L</th>
                    <th>Stock</th>
                    <th>Reorder</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fuels as $fuel)
                    <tr>
                        <td>{{ $fuel->name }}</td>
                        <td>{{ $fuel->station->name }}</td>
                        <td>${{ number_format($fuel->price_per_liter, 2) }}</td>
                        <td>{{ number_format($fuel->stock_liters, 3) }} L</td>
                        <td>{{ number_format($fuel->reorder_level, 3) }} L</td>
                        <td><span class="status-badge {{ $fuel->status === 'available' ? 'status-active' : 'status-inactive' }}">{{ ucfirst($fuel->status) }}</span></td>
                        <td>
                            <a href="{{ route('fuels.edit', $fuel) }}">Edit</a>
                            <form action="{{ route('fuels.destroy', $fuel) }}" method="POST" style="display:inline-block;">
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
