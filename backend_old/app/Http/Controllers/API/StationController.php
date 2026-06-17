<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Station;
use Illuminate\Http\Request;

class StationController extends Controller
{
    public function index()
    {
        return Station::with('fuels')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:500',
            'manager_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'status' => 'required|in:active,inactive'
        ]);

        return Station::create($data);
    }

    public function show(Station $station)
    {
        return $station->load(['fuels', 'sales']);
    }

    public function update(Request $request, Station $station)
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'location' => 'sometimes|string|max:500',
            'manager_name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:50',
            'email' => 'sometimes|email|max:255',
            'address' => 'sometimes|string|max:500',
            'status' => 'sometimes|in:active,inactive'
        ]);

        $station->update($data);

        return $station;
    }

    public function destroy(Station $station)
    {
        $station->delete();
        return response()->json(['message' => 'Station deleted']);
    }
}
