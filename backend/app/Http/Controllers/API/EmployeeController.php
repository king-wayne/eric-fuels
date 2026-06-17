<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        return Employee::with('station')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'station_id' => 'required|exists:stations,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'role' => 'required|string|max:100',
            'hired_at' => 'nullable|date',
            'status' => 'required|in:active,inactive',
        ]);

        return Employee::create($data);
    }

    public function show(Employee $employee)
    {
        return $employee->load('station');
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'station_id' => 'sometimes|exists:stations,id',
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255',
            'phone' => 'sometimes|string|max:50',
            'role' => 'sometimes|string|max:100',
            'hired_at' => 'sometimes|date',
            'status' => 'sometimes|in:active,inactive',
        ]);

        $employee->update($data);

        return $employee;
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return response()->json(['message' => 'Employee deleted']);
    }
}
