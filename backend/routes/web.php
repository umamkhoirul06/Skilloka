<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CourseScheduleController;

Route::get('/', function () {
    return redirect()->route('admin.login');
});


// ================= ADMIN AUTH =================
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');


// ================= ADMIN AREA =================
Route::middleware(['auth:web'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])->name('dashboard');


    // Profile
    Route::get('/profile', function () {
        return view('admin.profile');
    })->name('lpk.profile');


    // Courses
    Route::resource('courses', CourseController::class);


    // Students
    Route::resource('students', StudentController::class);


    // Bookings
    Route::resource('bookings', BookingController::class)
        ->except(['edit', 'update']);

    Route::patch(
        '/bookings/{booking}/status',
        [BookingController::class, 'updateStatus']
    )->name('bookings.status');


    // ================= TAMBAHAN =================
    // Course Schedule (SUPAYA auth()->user() TIDAK NULL)
    Route::resource('course-schedules', CourseScheduleController::class);

});


// ================= SUPER ADMIN =================
Route::middleware(['auth:web', 'super-admin'])
    ->prefix('super-admin')
    ->name('super.')
    ->group(function () {

    Route::get(
        '/dashboard',
        [\App\Http\Controllers\Admin\SuperAdmin\DashboardController::class, 'index']
    )->name('dashboard');

    Route::post(
        '/logout',
        [\App\Http\Controllers\Admin\AdminAuthController::class, 'logout']
    )->name('logout');

});