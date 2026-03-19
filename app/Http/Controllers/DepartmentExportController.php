<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DepartmentExportController extends Controller
{
    /**
     * Sanitize a string for use as filename (transliterate accents).
     */
    private function sanitizeFilename(string $name): string
    {
        $name = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $name);
        $name = preg_replace('/[^A-Za-z0-9_\-]/', '_', $name);
        return preg_replace('/_+/', '_', trim($name, '_'));
    }

    /**
     * Get department data for export.
     */
    private function getDepartmentData(string $id): array
    {
        $department = Department::with('employees.equipment.category')->findOrFail($id);

        $rows = [];
        foreach ($department->employees as $employee) {
            $equipmentDetails = [];
            foreach ($employee->equipment as $equip) {
                $detail = $equip->category->name . ': ' . $equip->brand . ' ' . $equip->model
                    . ' (S/N: ' . $equip->serial_number . ')';
                if ($equip->specs) {
                    $detail .= ' - ' . $equip->specs;
                }
                $equipmentDetails[] = $detail;
            }

            $rows[] = [
                'employee'  => $employee->name,
                'equipment' => implode(' | ', $equipmentDetails) ?: 'Sin equipos asignados',
            ];
        }

        $safeFilename = $this->sanitizeFilename($department->name) . '_Empleados_Equipos';

        return [
            'department' => $department,
            'rows'       => $rows,
            'filename'   => $safeFilename,
        ];
    }

}
