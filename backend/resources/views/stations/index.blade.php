@extends('layouts.app')

@section('title', 'Stations')

@section('content')
    <div class="page-title">
        <div>
            <h1>Stations</h1>
            <p class="muted">Overview of station locations, managers, and operational status.</p>
        </div>
        <a class="secondary" href="{{ route('stations.create') }}">Add Station</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Manager</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stations as $station)
                    <tr>
                        <td>{{ $station->name }}</td>
                        <td>{{ $station->location }}</td>
                        <td>{{ $station->manager_name }}</td>
                        <td>{{ $station->phone }}</td>
                        <td><span class="status-badge {{ $station->status === 'active' ? 'status-active' : 'status-inactive' }}">{{ ucfirst($station->status) }}</span></td>
                        <td>
                            <a href="{{ route('stations.edit', $station) }}">Edit</a>
                            <form action="{{ route('stations.destroy', $station) }}" method="POST" style="display:inline-block;">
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
