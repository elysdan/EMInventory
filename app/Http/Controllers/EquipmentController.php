<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class EquipmentController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view equipment', only: ['index', 'show']),
            new Middleware('permission:create equipment', only: ['create', 'store']),
            new Middleware('permission:edit equipment', only: ['edit', 'update']),
            new Middleware('permission:delete equipment', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $equipment = \App\Models\Equipment::with(['category', 'employee.department'])->get();
        return view('equipment.index', compact('equipment'));
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
        $employees = \App\Models\Employee::with('department')->get();
        $departments = \App\Models\Department::all();
        return view('equipment.form', compact('categories', 'employees', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'employee_id' => 'nullable|exists:employees,id',
            'department_id' => 'nullable|exists:departments,id',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'bien_nacional' => 'nullable|string|max:255',
            'status' => 'required|string|max:255',
            'processor' => 'nullable|string|max:255',
            'ram' => 'nullable|string|max:255',
            'hard_drive' => 'nullable|string|max:255',
            'mac_address' => 'nullable|string|max:255',
            'specs' => 'nullable|string',
        ]);

        \App\Models\Equipment::create($validated);

        return redirect()->route('equipment.index')->with('success', 'Equipment created successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $equipment = \App\Models\Equipment::findOrFail($id);
        $categories = \App\Models\Category::all();
        $employees = \App\Models\Employee::with('department')->get();
        $departments = \App\Models\Department::all();
        return view('equipment.form', compact('equipment', 'categories', 'employees', 'departments'));
    }

    public function update(Request $request, string $id)
    {
        $equipment = \App\Models\Equipment::findOrFail($id);
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'employee_id' => 'nullable|exists:employees,id',
            'department_id' => 'nullable|exists:departments,id',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'bien_nacional' => 'nullable|string|max:255',
            'status' => 'required|string|max:255',
            'processor' => 'nullable|string|max:255',
            'ram' => 'nullable|string|max:255',
            'hard_drive' => 'nullable|string|max:255',
            'mac_address' => 'nullable|string|max:255',
            'specs' => 'nullable|string',
        ]);

        $equipment->update($validated);

        return redirect()->route('equipment.index')->with('success', 'Equipment updated successfully.');
    }

    public function destroy(string $id)
    {
        $equipment = \App\Models\Equipment::findOrFail($id);
        $equipment->delete();
        return redirect()->route('equipment.index')->with('success', 'Equipment deleted successfully.');
    }
}
