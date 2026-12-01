<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;




Route::get('/', HomeController::class)->name('home');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
Route::get('/admissions', AdmissionController::class)->name('admissions');
Route::view('/social', 'social')->name('social');
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');




Route::get('/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'can:access-admin'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->name('admin.')
    ->middleware(['auth', 'verified', 'can:access-admin'])
    ->group(function () {
        Route::get('/courses', [AdminCourseController::class, 'index'])
            ->name('courses.index');

        Route::get('/courses/create', [AdminCourseController::class, 'create'])
            ->name('courses.create');

        Route::post('/courses', [AdminCourseController::class, 'store'])
            ->name('courses.store');

        Route::get('/courses/{course}/edit', [AdminCourseController::class, 'edit'])
            ->name('courses.edit');

        Route::put('/courses/{course}', [AdminCourseController::class, 'update'])
            ->name('courses.update');

        Route::get('/courses/{course}/confirm-delete', [AdminCourseController::class, 'confirmDelete'])
            ->name('courses.confirm-delete');

        Route::delete('/courses/{course}', [AdminCourseController::class, 'destroy'])
            ->name('courses.destroy');
        Route::get('/staff', [AdminStaffController::class, 'index'])
            ->name('staff.index');

        Route::post('/staff', [AdminStaffController::class, 'store'])
            ->name('staff.store');

        Route::delete('/staff/{staff}', [AdminStaffController::class, 'destroy'])
            ->name('staff.destroy');
    });

require __DIR__.'/auth.php';
