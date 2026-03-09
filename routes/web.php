<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\DepartmentExportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'equipmentCount'  => \App\Models\Equipment::count(),
        'employeeCount'   => \App\Models\Employee::count(),
        'categoryCount'   => \App\Models\Category::count(),
        'departmentCount' => \App\Models\Department::count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('departments', DepartmentController::class);

    // Department exports
    Route::get('departments/{department}/export/csv', [DepartmentExportController::class, 'csv'])->name('departments.export.csv');
    Route::get('departments/{department}/export/xlsx', [DepartmentExportController::class, 'xlsx'])->name('departments.export.xlsx');
    Route::get('departments/{department}/export/pdf', [DepartmentExportController::class, 'pdf'])->name('departments.export.pdf');
    Route::resource('employees', EmployeeController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('categories.sub-categories', SubCategoryController::class)->except(['index', 'show']);
    Route::resource('equipment', EquipmentController::class);

    Route::middleware(['role:Admin'])->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class);
    });
});

require __DIR__.'/auth.php';
