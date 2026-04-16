<?php


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\DoctorController as AdminDoctorController;
use App\Http\Controllers\Admin\PatientController as AdminPatientController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\Admin\BedController as AdminBedController;
use App\Http\Controllers\Admin\BillController as AdminBillController;
use App\Http\Controllers\Doctor\DoctorDashboardController;
use App\Http\Controllers\Doctor\DoctorAppointmentController;
use App\Http\Controllers\Doctor\ConsultationController;
use App\Http\Controllers\Doctor\DoctorScheduleController;
use App\Http\Controllers\Admin\UserController;


// Public
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/contact', [ContactController::class, 'store']);
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'stats']);
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

});


// Protected
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/appointment', [AppointmentController::class, 'store']);

    // Admin Dashboard
    Route::middleware(['is_admin'])->prefix('admin')->group(function () {

        // Departments (admin-prefixed)
        Route::get('departments', [DepartmentController::class, 'index']);
        Route::post('departments', [DepartmentController::class, 'store']);

        // Admin Resources
        Route::apiResource('doctors', AdminDoctorController::class);
        Route::apiResource('patients', AdminPatientController::class);
        Route::apiResource('staff', AdminStaffController::class);
        Route::apiResource('beds', AdminBedController::class);
        Route::apiResource('bills', AdminBillController::class);
    });

    // Departments (plain path for FE expecting /api/departments)
 Route::middleware(['is_admin'])->group(function () {
    Route::get('departments', [DepartmentController::class, 'index']);
    Route::post('departments', [DepartmentController::class, 'store']);
    Route::put('departments/{id}', [DepartmentController::class, 'update']);      // ADD THIS
    Route::delete('departments/{id}', [DepartmentController::class, 'destroy']);  // ADD THIS
});


    // Doctor APIs
    Route::middleware(['role:doctor'])->prefix('doctor')->group(function () {
        Route::get('dashboard', [DoctorDashboardController::class, 'index']);
        Route::get('appointments', [DoctorAppointmentController::class, 'index']);
        Route::post('consultations', [ConsultationController::class, 'store']);
        Route::get('schedules', [DoctorScheduleController::class, 'index']);
        Route::post('schedules', [DoctorScheduleController::class, 'store']);
    });
});
