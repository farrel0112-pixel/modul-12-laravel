<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class EmployeeController extends Controller
{
    public function index()
    {
        $pageTitle = 'Employee List';

        return view('employee.index', compact('pageTitle'));
    }

    public function getData(Request $request)
    {
        $employees = Employee::with('position');

        if ($request->ajax()) {
            return datatables()->of($employees)
                ->addIndexColumn()
                ->addColumn('actions', function ($employee) {
                    return view('employee.actions', compact('employee'))->render();
                })
                ->toJson();
        }

        return response()->json([]);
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
            'cv' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $cv = $validated['cv'] ?? null;
        unset($validated['cv']);

        if ($cv) {
            $validated['original_filename'] = $cv->getClientOriginalName();
            $validated['encrypted_filename'] = $cv->store('files', 'local');
        }

        Employee::create($validated);

        Alert::success(
            'Added Successfully',
            'Employee Data Added Successfully.'
        );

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
            'cv' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $cv = $validated['cv'] ?? null;
        unset($validated['cv']);

        $employee = Employee::findOrFail($id);

        if ($cv) {
            if ($employee->encrypted_filename) {
                Storage::disk('local')->delete($employee->encrypted_filename);
            }

            $validated['original_filename'] = $cv->getClientOriginalName();
            $validated['encrypted_filename'] = $cv->store('files', 'local');
        }

        $employee->update($validated);

        Alert::success(
            'Changed Successfully',
            'Employee Data Changed Successfully.'
        );

        return redirect()->route('employees.index');
    }

    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);

        if ($employee->encrypted_filename) {
            Storage::disk('local')->delete($employee->encrypted_filename);
        }

        $employee->delete();

        Alert::success(
            'Deleted Successfully',
            'Employee Data Deleted Successfully.'
        );

        return redirect()->route('employees.index');
    }
}
