<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class EmployeeController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view employees', only: ['index', 'show']),
            new Middleware('permission:create employees', only: ['create', 'store']),
            new Middleware('permission:edit employees', only: ['edit', 'update']),
            new Middleware('permission:delete employees', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = \App\Models\Employee::with('department')->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $departments = \App\Models\Department::all();
        return view('employees.form', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'ci' => 'nullable|string|max:50',
            'department_id' => 'required|exists:departments,id',
        ]);
        \App\Models\Employee::create($validated);
        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $employee = \App\Models\Employee::findOrFail($id);
        $departments = \App\Models\Department::all();
        return view('employees.form', compact('employee', 'departments'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'ci' => 'nullable|string|max:50',
            'department_id' => 'required|exists:departments,id',
        ]);
        $employee = \App\Models\Employee::findOrFail($id);
        $employee->update($validated);
        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy(string $id)
    {
        $employee = \App\Models\Employee::findOrFail($id);
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}
