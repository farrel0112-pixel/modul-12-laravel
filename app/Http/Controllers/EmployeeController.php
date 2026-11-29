<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('position')->get();

        return view('employee.index', compact('employees'));
    }

    public function create()
    {
        $positions = Position::all();

        return view('employee.create', compact('positions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'firstname' => 'required',
            'lastname' => 'nullable',
            'email' => 'required|email|unique:employees,email',
            'age' => 'required|numeric',
            'position_id' => 'required|exists:positions,id',
        ]);

        Employee::create($validated);

        return redirect()->route('employees.index');
    }

    public function show(string $id)
    {
        $employee = Employee::with('position')->findOrFail($id);

        return view('employee.show', compact('employee'));
    }

    public function edit(string $id)
    {
        $employee = Employee::findOrFail($id);
        $positions = Position::all();

        return view('employee.edit', compact('employee', 'positions'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'firstname' => 'required',
            'lastname' => 'nullable',
            'email' => 'required|email|unique:employees,email,' . $id,
            'age' => 'required|numeric',
            'position_id' => 'required|exists:positions,id',
        ]);

        $employee = Employee::findOrFail($id);
        $employee->update($validated);

        return redirect()->route('employees.index');
    }

    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()->route('employees.index');
    }
}
