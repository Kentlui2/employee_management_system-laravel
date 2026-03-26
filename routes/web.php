<?php
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
    
Route::middleware(['auth'])->group(function () {
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit'); // note {employee} parameter
    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update'); // update route

    Route::middleware('role:admin')->group(function () {
        Route::resource('employees', EmployeeController::class)->except(['index']);
        Route::get('/reports/salary', [EmployeeController::class, 'salaryReport'])->name('reports.salary');
    });
});

require __DIR__.'/auth.php';
