<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\JobTitleController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SalaryMonthController;
use App\Http\Controllers\EmpSalaryController;
use App\Http\Controllers\SearchController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('home');
    });

    Route::get('salary-months', [SalaryMonthController::class, 'index'])->name('salary-months.index');

    Route::middleware('role:admin')->group(function () {
        Route::get('salary-months/create', [SalaryMonthController::class, 'create'])->name('salary-months.create');
        Route::post('salary-months', [SalaryMonthController::class, 'store'])->name('salary-months.store');

        // الإكسل والإيميلات للأدمن بس
        Route::get('search/export', [SearchController::class, 'export'])->name('search.export');
        Route::post('search/emails', [SearchController::class, 'sendEmails'])->name('search.emails');
    });

    Route::get('salary-months/{salaryMonth}', [SalaryMonthController::class, 'show'])->name('salary-months.show');

    // العرض متاح للأدمن والمحرر
    Route::get('search', [SearchController::class, 'index'])->name('search.index');
    Route::get('search/names', [SearchController::class, 'searchNames'])->name('search.names');

    Route::middleware('role:salaryEditor')->group(function () {
        // الحفظ للمحرر بس
        Route::post('search', [SearchController::class, 'update'])->name('search.update');

        Route::post('salary-months/{salaryMonth}/close', [SalaryMonthController::class, 'close'])->name('salary-months.close');
        Route::get('salary-months/{salaryMonth}/salaries/create', [EmpSalaryController::class, 'create'])->name('emp-salaries.create');
        Route::post('salary-months/{salaryMonth}/salaries', [EmpSalaryController::class, 'store'])->name('emp-salaries.store');
        Route::get('emp-salaries/{empSalary}/edit', [EmpSalaryController::class, 'edit'])->name('emp-salaries.edit');
        Route::put('emp-salaries/{empSalary}', [EmpSalaryController::class, 'update'])->name('emp-salaries.update');
        Route::delete('emp-salaries/{empSalary}', [EmpSalaryController::class, 'destroy'])->name('emp-salaries.destroy');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('branches', BranchController::class);
        Route::resource('departments', DepartmentController::class);
        Route::resource('job-titles', JobTitleController::class);
        Route::resource('employees', EmployeeController::class);
    });
});
