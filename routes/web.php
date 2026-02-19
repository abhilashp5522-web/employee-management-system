<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
// Auth Routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get(
    '/departments/{id}/designations',
    [AuthController::class, 'getDesignations']
)->middleware('auth');

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [AuthController::class, 'showUpdateProfile'])->name('show.update.profile');
    Route::post('/profile/update', [AuthController::class, 'update'])->name('update.profile.submit');
    // Route::get('/get-designations/{departmentId}', [AuthController::class, 'getDesignations']);
});

// Employee Routes
Route::middleware(['auth'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/home', [EmployeeController::class, 'home'])->name('home');

    // Leave Management
    Route::get('/leaves', [EmployeeController::class, 'index'])->name('show.leave.index');
    Route::get('/leave/create', [EmployeeController::class, 'showCreate'])->name('show.leave.create');
    Route::post('/leave/create', [EmployeeController::class, 'create'])->name('leave.create.submit');
    Route::get('/leave/{leave}', [EmployeeController::class, 'show'])->name('show.leave');
    Route::get('/leave/{leave}/edit', [EmployeeController::class, 'showUpdate'])->name('show.leave.update');
    Route::put('/leave/{leave}', [EmployeeController::class, 'update'])->name('show.leave.update.submit');
    Route::delete('/leave/{leave}', [EmployeeController::class, 'destroy'])->name('destroy.leave');
});

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/home', [AdminController::class, 'home'])->name('home');

    // Admin Leave Management
    Route::get('/leaves', [AdminController::class, 'index'])->name('show.leave.index'); // Assuming this name
    Route::get('/leaves/{leave}', [AdminController::class, 'show'])->name('show.leave');
    Route::post('/leaves/{leave}/approve', [AdminController::class, 'approve'])->name('approve.leave');
    Route::post('/leaves/{leave}/reject', [AdminController::class, 'reject'])->name('reject.leave');

    // User/Employee Views
    Route::get('/users', [AdminController::class, 'employeeView'])->name('show.employess');
    Route::get('/users/{user}/leaves', [AdminController::class, 'employeeIndex'])->name('show.employess.index'); // Fixed name
    Route::get('/users/{user}/attendance', [AdminController::class, 'attendanceIndex'])->name('show.employees.attendance'); // Fixed name
});

// Attendance Routes
Route::middleware(['auth'])->prefix('attendance')->name('attendance.')->group(function () {
    Route::get('/', [AttendanceController::class, 'index'])->name('index');
    Route::post('/clock-in', [AttendanceController::class, 'store'])->name('clockIn');
    Route::put('/clock-out/{id}', [AttendanceController::class, 'update'])->name('clockOut');

    // New Pause/Resume Routes
    Route::post('/{id}/pause', [AttendanceController::class, 'pause'])->name('pause');
    Route::post('/{id}/resume', [AttendanceController::class, 'resume'])->name('resume');
});
