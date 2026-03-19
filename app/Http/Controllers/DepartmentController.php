<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class DepartmentController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view departments', only: ['index', 'show']),
            new Middleware('permission:create departments', only: ['create', 'store']),
            new Middleware('permission:edit departments', only: ['edit', 'update']),
            new Middleware('permission:delete departments', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = Department::all();
        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:255',
        ]);
        \App\Models\Department::create($validated);
        return redirect()->route('departments.index')->with('success', 'Department created successfully.');
    }

    public function show(string $id)
    {
        $department = Department::with('employees.equipment.category')->findOrFail($id);

        // Compute equipment status for each employee
        foreach ($department->employees as $employee) {
            $categories = $employee->equipment->pluck('category.name')->map(fn($n) => strtolower($n))->toArray();

            $hasLaptop  = in_array('laptops', $categories);
            $hasCpu     = in_array('cpu', $categories);
            $hasMonitor = in_array('monitores', $categories) || in_array('pantallas', $categories);
            $hasTeclado = in_array('teclados', $categories);
            $hasMouse   = in_array('mouse', $categories);

            if (empty($categories)) {
                $employee->equip_status = 'sin_equipo';
                $employee->equip_missing = [];
            } elseif ($hasLaptop) {
                // Laptop = complete workstation
                $employee->equip_status = 'completo';
                $employee->equip_missing = [];
            } else {
                // Without laptop, the minimum is: CPU + Monitor + Teclado + Mouse
                $missing = [];
                if (!$hasCpu)     $missing[] = 'CPU';
                if (!$hasMonitor) $missing[] = 'Monitor';
                if (!$hasTeclado) $missing[] = 'Teclado';
                if (!$hasMouse)   $missing[] = 'Mouse';

                $employee->equip_status = empty($missing) ? 'completo' : 'incompleto';
                $employee->equip_missing = $missing;
            }
        }

        return view('departments.show', compact('department'));
    }

    public function edit(string $id)
    {
        $department = \App\Models\Department::findOrFail($id);
        return view('departments.form', compact('department'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:255',
        ]);
        $department = \App\Models\Department::findOrFail($id);
        $department->update($validated);
        return redirect()->route('departments.index')->with('success', 'Department updated successfully.');
    }

    public function destroy(string $id)
    {
        $department = \App\Models\Department::findOrFail($id);
        $department->delete();
        return redirect()->route('departments.index')->with('success', 'Department deleted successfully.');
    }
}
